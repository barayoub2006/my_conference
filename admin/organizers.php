<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$pageTitle = 'Organizers Management | AI Security Conference';
$extraAdminCss = '../assets/css/organizers.css';

$errors = [];
$successMsg = '';

$formState = [
    'id' => '',
    'full_name' => '',
    'role' => '',
    'institution' => '',
    'photo' => ''
];

function saveOrganizerPhoto(array $fileInput, string $fallbackPhoto = ''): array {
    if (empty($fileInput) || ($fileInput['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $fallbackPhoto, 'error' => null];
    }
    if (($fileInput['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $fallbackPhoto, 'error' => 'Photo upload failed.'];
    }
    if (($fileInput['size'] ?? 0) > 3 * 1024 * 1024) {
        return ['path' => $fallbackPhoto, 'error' => 'Photo size must not exceed 3 MB.'];
    }

    $ext = strtolower(pathinfo($fileInput['name'] ?? '', PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        return ['path' => $fallbackPhoto, 'error' => 'Only JPG, JPEG, PNG, and WEBP images are allowed.'];
    }

    $uploadDir = __DIR__ . '/../images/organizers/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return ['path' => $fallbackPhoto, 'error' => 'Unable to create upload folder.'];
    }

    $fileName = 'org_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destPath = $uploadDir . $fileName;
    if (!move_uploaded_file($fileInput['tmp_name'], $destPath)) {
        return ['path' => $fallbackPhoto, 'error' => 'Unable to save uploaded photo.'];
    }

    return ['path' => 'images/organizers/' . $fileName, 'error' => null];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $deleteId = filter_var($_POST['delete_id'] ?? null, FILTER_VALIDATE_INT);
        if ($deleteId && $deleteId > 0) {
            try {
                $stmtDel = $pdo->prepare("DELETE FROM `organisateurs` WHERE id = :id");
                $stmtDel->execute([':id' => $deleteId]);
                $successMsg = 'Organizer removed successfully.';
            } catch (Throwable $e) {
                error_log('Delete organizer error: ' . $e->getMessage());
                $errors[] = 'Could not delete organizer.';
            }
        }
    } else {
        $editId = filter_var($_POST['edit_id'] ?? null, FILTER_VALIDATE_INT);
        $fullName = CleanText($_POST['full_name'] ?? '');
        $role = CleanText($_POST['role'] ?? '');
        $institution = CleanText($_POST['institution'] ?? '');
        $existingPhoto = CleanText($_POST['existing_photo'] ?? '');

        $formState = [
            'id' => $editId ? (string) $editId : '',
            'full_name' => $fullName,
            'role' => $role,
            'institution' => $institution,
            'photo' => $existingPhoto
        ];

        if ($fullName === '') {
            $errors[] = 'Full name is required.';
        }
        if ($role === '') {
            $errors[] = 'Role is required.';
        }
        if ($institution === '') {
            $errors[] = 'Institution is required.';
        }

        $photoResult = saveOrganizerPhoto($_FILES['photo'] ?? [], $existingPhoto);
        if ($photoResult['error'] !== null) {
            $errors[] = $photoResult['error'];
        }

        if (empty($errors)) {
            $photoPath = $photoResult['path'] !== '' ? $photoResult['path'] : null;

            try {
                if ($editId && $editId > 0) {
                    $stmtUpd = $pdo->prepare("
                        UPDATE `organisateurs`
                        SET full_name = :full_name, role = :role, institution = :institution, photo = :photo
                        WHERE id = :id
                    ");
                    $stmtUpd->execute([
                        ':full_name' => $fullName,
                        ':role' => $role,
                        ':institution' => $institution,
                        ':photo' => $photoPath,
                        ':id' => $editId
                    ]);
                    $successMsg = 'Organizer updated successfully.';
                } else {
                    $stmtIns = $pdo->prepare("
                        INSERT INTO `organisateurs` (full_name, role, institution, photo)
                        VALUES (:full_name, :role, :institution, :photo)
                    ");
                    $stmtIns->execute([
                        ':full_name' => $fullName,
                        ':role' => $role,
                        ':institution' => $institution,
                        ':photo' => $photoPath
                    ]);
                    $successMsg = 'Organizer added successfully.';
                }

                $formState = [
                    'id' => '',
                    'full_name' => '',
                    'role' => '',
                    'institution' => '',
                    'photo' => ''
                ];
            } catch (Throwable $e) {
                error_log('Save organizer error: ' . $e->getMessage());
                $errors[] = 'Failed to save organizer in database.';
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $reqEditId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($reqEditId && $reqEditId > 0) {
        $stmtEdit = $pdo->prepare("SELECT * FROM `organisateurs` WHERE id = :id LIMIT 1");
        $stmtEdit->execute([':id' => $reqEditId]);
        $rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);
        if ($rowEdit) {
            $formState = [
                'id' => (string) $rowEdit['id'],
                'full_name' => (string) $rowEdit['full_name'],
                'role' => (string) $rowEdit['role'],
                'institution' => (string) $rowEdit['institution'],
                'photo' => (string) ($rowEdit['photo'] ?? '')
            ];
        }
    }
}

$organizers = [];
try {
    $stmtOrg = $pdo->query("SELECT * FROM `organisateurs` ORDER BY id ASC");
    $organizers = $stmtOrg ? $stmtOrg->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $e) {
    error_log('Load organizers error: ' . $e->getMessage());
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="container">
    <header>
        <div>
            <h1>Organizing Team</h1>
            <p>Manage your conference organizing team members.</p>
        </div>
        <a href="dashboard.php" class="back-btn">Dashboard</a>
    </header>

    <section class="form-section">
        <h2 id="form-title"><?php echo $formState['id'] !== '' ? 'Edit Organizer' : 'Add Organizer Member'; ?></h2>

        <?php if (!empty($errors)): ?>
            <div style="color:#b91c1c;background:#fee2e2;padding:10px 14px;border-radius:8px;margin-bottom:14px;">
                <?php foreach ($errors as $err): ?>
                    <p><?php echo e($err); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($successMsg !== ''): ?>
            <div style="color:#15803d;background:#dcfce7;padding:10px 14px;border-radius:8px;margin-bottom:14px;">
                <p><?php echo e($successMsg); ?></p>
            </div>
        <?php endif; ?>

        <form id="organizer-form" method="POST" action="organizers.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" id="edit-id" name="edit_id" value="<?php echo e($formState['id']); ?>">
            <input type="hidden" id="existing-photo" name="existing_photo" value="<?php echo e($formState['photo']); ?>">

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="full_name" placeholder="Enter full name" value="<?php echo e($formState['full_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <input type="text" id="role" name="role" placeholder="e.g. General Chair" value="<?php echo e($formState['role']); ?>" required>
            </div>

            <div class="form-group">
                <label for="institution">Institution</label>
                <input type="text" id="institution" name="institution" placeholder="University or Institution" value="<?php echo e($formState['institution']); ?>" required>
            </div>

            <div class="form-group">
                <label for="photo">Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*">
            </div>

            <div class="preview">
                <?php
                    $previewSrc = $formState['photo'] !== '' ? '../' . ltrim($formState['photo'], '/') : '';
                ?>
                <img id="photo-preview" src="<?php echo e($previewSrc); ?>" alt="Photo Preview" style="display: <?php echo $previewSrc !== '' ? 'block' : 'none'; ?>;">
            </div>

            <div class="form-buttons">
                <button type="submit" id="save-btn"><?php echo $formState['id'] !== '' ? 'Update Organizer' : 'Add Organizer'; ?></button>
                <button type="button" id="cancel-btn">Cancel</button>
            </div>
        </form>
    </section>

    <section class="team-section">
        <div class="section-header">
            <div>
                <h2>Our Organizing Team</h2>
                <p>Manage your team members here.</p>
            </div>
            <span id="total-count"><?php echo count($organizers); ?> Members</span>
        </div>

        <div class="team-grid" id="team-grid">
            <?php if (empty($organizers)): ?>
                <p style="color:#a9c8ec;">No organizing team members found.</p>
            <?php else: ?>
                <?php foreach ($organizers as $org): ?>
                    <?php
                        $orgId = (int) $org['id'];
                        $orgPhoto = trim((string) ($org['photo'] ?? ''));
                        $imgSrc = '../' . resolveImagePath($orgPhoto);
                    ?>
                    <div class="organizer-card">
                        <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($org['full_name']); ?>">
                        <h3><?php echo e($org['full_name']); ?></h3>
                        <p class="role"><?php echo e($org['role']); ?></p>
                        <p class="institution"><?php echo e($org['institution']); ?></p>
                        <div class="actions">
                            <a href="organizers.php?edit=<?php echo $orgId; ?>" class="edit-btn">Edit</a>
                            <form method="POST" action="organizers.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this organizer?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="delete_id" value="<?php echo $orgId; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<script src="../assets/js/organizers.js"></script>
</div>
</body>
</html>

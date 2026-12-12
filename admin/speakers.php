<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$pageTitle = 'Speakers Management | AI Security Conference';
$extraAdminCss = '../assets/css/speakers-admin.css';

$errors = [];
$successMsg = '';

$formState = [
    'id' => '',
    'full_name' => '',
    'job_title' => '',
    'bio' => '',
    'sessions' => '',
    'photo' => ''
];

function saveSpeakerPhoto(array $fileInput, string $fallbackPhoto = ''): array {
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

    $uploadDir = __DIR__ . '/../images/speakers/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return ['path' => $fallbackPhoto, 'error' => 'Unable to create upload folder.'];
    }

    $fileName = 'speaker_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destPath = $uploadDir . $fileName;
    if (!move_uploaded_file($fileInput['tmp_name'], $destPath)) {
        return ['path' => $fallbackPhoto, 'error' => 'Unable to save uploaded photo.'];
    }

    return ['path' => 'images/speakers/' . $fileName, 'error' => null];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $deleteId = filter_var($_POST['delete_id'] ?? null, FILTER_VALIDATE_INT);
        if ($deleteId && $deleteId > 0) {
            try {
                $stmtDel = $pdo->prepare("DELETE FROM `speakers` WHERE id = :id");
                $stmtDel->execute([':id' => $deleteId]);
                $successMsg = 'Speaker deleted successfully.';
            } catch (Throwable $e) {
                error_log('Delete speaker error: ' . $e->getMessage());
                $errors[] = 'Could not delete speaker.';
            }
        }
    } else {
        $editId = filter_var($_POST['edit_id'] ?? null, FILTER_VALIDATE_INT);
        $fullName = CleanText($_POST['full_name'] ?? '');
        $jobTitle = CleanText($_POST['job_title'] ?? '');
        $bio = CleanText($_POST['bio'] ?? '');
        $sessionsRaw = (string) ($_POST['sessions'] ?? '');
        $existingPhoto = CleanText($_POST['existing_photo'] ?? '');

        $formState = [
            'id' => $editId ? (string) $editId : '',
            'full_name' => $fullName,
            'job_title' => $jobTitle,
            'bio' => $bio,
            'sessions' => $sessionsRaw,
            'photo' => $existingPhoto
        ];

        if ($fullName === '') {
            $errors[] = 'Full name is required.';
        }
        if ($jobTitle === '') {
            $errors[] = 'Job title is required.';
        }
        if ($bio === '') {
            $errors[] = 'Biography is required.';
        }

        $photoResult = saveSpeakerPhoto($_FILES['photo'] ?? [], $existingPhoto);
        if ($photoResult['error'] !== null) {
            $errors[] = $photoResult['error'];
        }

        if (empty($errors)) {
            $photoPath = $photoResult['path'] !== '' ? $photoResult['path'] : null;
            $sessionLines = array_values(array_filter(
                array_map(static fn($line) => CleanText($line), preg_split('/\r\n|\r|\n/', $sessionsRaw)),
                static fn($line) => $line !== ''
            ));

            try {
                $pdo->beginTransaction();

                if ($editId && $editId > 0) {
                    $stmtUpd = $pdo->prepare("
                        UPDATE `speakers`
                        SET full_name = :full_name, job_title = :job_title, bio = :bio, photo = :photo
                        WHERE id = :id
                    ");
                    $stmtUpd->execute([
                        ':full_name' => $fullName,
                        ':job_title' => $jobTitle,
                        ':bio' => $bio,
                        ':photo' => $photoPath,
                        ':id' => $editId
                    ]);
                    $speakerId = $editId;

                    $stmtClearSess = $pdo->prepare("DELETE FROM `speaker_sessions` WHERE speaker_id = :sid");
                    $stmtClearSess->execute([':sid' => $speakerId]);
                } else {
                    $stmtIns = $pdo->prepare("
                        INSERT INTO `speakers` (full_name, job_title, bio, photo)
                        VALUES (:full_name, :job_title, :bio, :photo)
                    ");
                    $stmtIns->execute([
                        ':full_name' => $fullName,
                        ':job_title' => $jobTitle,
                        ':bio' => $bio,
                        ':photo' => $photoPath
                    ]);
                    $speakerId = (int) $pdo->lastInsertId();
                }

                if (!empty($sessionLines)) {
                    $stmtSess = $pdo->prepare("INSERT INTO `speaker_sessions` (speaker_id, session_name) VALUES (:sid, :sname)");
                    foreach ($sessionLines as $sName) {
                        $stmtSess->execute([
                            ':sid' => $speakerId,
                            ':sname' => $sName
                        ]);
                    }
                }

                $pdo->commit();
                $successMsg = ($editId && $editId > 0) ? 'Speaker updated successfully.' : 'Speaker added successfully.';
                $formState = [
                    'id' => '',
                    'full_name' => '',
                    'job_title' => '',
                    'bio' => '',
                    'sessions' => '',
                    'photo' => ''
                ];
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Save speaker error: ' . $e->getMessage());
                $errors[] = 'Failed to save speaker in database.';
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $reqEditId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($reqEditId && $reqEditId > 0) {
        $stmtEdit = $pdo->prepare("SELECT * FROM `speakers` WHERE id = :id LIMIT 1");
        $stmtEdit->execute([':id' => $reqEditId]);
        $rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);
        if ($rowEdit) {
            $stmtEditSess = $pdo->prepare("SELECT session_name FROM `speaker_sessions` WHERE speaker_id = :sid ORDER BY id ASC");
            $stmtEditSess->execute([':sid' => $reqEditId]);
            $sessList = $stmtEditSess->fetchAll(PDO::FETCH_COLUMN);

            $formState = [
                'id' => (string) $rowEdit['id'],
                'full_name' => (string) $rowEdit['full_name'],
                'job_title' => (string) $rowEdit['job_title'],
                'bio' => (string) $rowEdit['bio'],
                'sessions' => implode("\n", $sessList),
                'photo' => (string) ($rowEdit['photo'] ?? '')
            ];
        }
    }
}

$speakers = [];
try {
    $stmtSp = $pdo->query("SELECT * FROM `speakers` ORDER BY id ASC");
    $speakers = $stmtSp ? $stmtSp->fetchAll(PDO::FETCH_ASSOC) : [];

    $stmtAllSess = $pdo->query("SELECT speaker_id, session_name FROM `speaker_sessions` ORDER BY id ASC");
    $sessionsBySpeaker = [];
    if ($stmtAllSess) {
        foreach ($stmtAllSess->fetchAll(PDO::FETCH_ASSOC) as $sRow) {
            $sessionsBySpeaker[(int) $sRow['speaker_id']][] = $sRow['session_name'];
        }
    }
} catch (Throwable $e) {
    error_log('Load speakers error: ' . $e->getMessage());
    $sessionsBySpeaker = [];
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="container">
    <header class="page-header">
        <div>
            <h1>Speakers Management</h1>
            <p>Manage your conference speakers here.</p>
        </div>
        <a href="dashboard.php" class="back-btn">Dashboard</a>
    </header>

    <section class="form-section">
        <h2 id="form-title"><?php echo $formState['id'] !== '' ? 'Update Speaker' : 'Add New Speaker'; ?></h2>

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

        <form id="speaker-form" method="POST" action="speakers.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" id="edit-id" name="edit_id" value="<?php echo e($formState['id']); ?>">
            <input type="hidden" id="existing-photo" name="existing_photo" value="<?php echo e($formState['photo']); ?>">

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="full_name" placeholder="Enter full name" value="<?php echo e($formState['full_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="job">Job Title</label>
                <input type="text" id="job" name="job_title" placeholder="e.g. Computer Science Professor" value="<?php echo e($formState['job_title']); ?>" required>
            </div>

            <div class="form-group">
                <label for="bio">Biography</label>
                <textarea id="bio" name="bio" placeholder="Write a short biography..." rows="4" required><?php echo e($formState['bio']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="sessions">Sessions</label>
                <textarea id="sessions" name="sessions" placeholder="Enter sessions, one per line" rows="3"><?php echo e($formState['sessions']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="photo">Speaker Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*">
                <div class="preview">
                    <?php
                        $previewSrc = $formState['photo'] !== '' ? '../' . ltrim($formState['photo'], '/') : '';
                    ?>
                    <img id="photo-preview" src="<?php echo e($previewSrc); ?>" alt="Photo Preview" style="display: <?php echo $previewSrc !== '' ? 'block' : 'none'; ?>;">
                </div>
            </div>

            <div class="form-buttons">
                <button type="submit" id="save-btn"><?php echo $formState['id'] !== '' ? 'Update Speaker' : 'Add Speaker'; ?></button>
                <button type="button" id="cancel-btn">Cancel</button>
            </div>
        </form>
    </section>

    <section class="speakers-section">
        <div class="section-header">
            <div>
                <h2>Our Speakers</h2>
                <p>Manage all conference speakers.</p>
            </div>
            <span id="total-count"><?php echo count($speakers); ?> Speakers</span>
        </div>

        <div class="speakers-grid" id="speakers-grid">
            <?php if (empty($speakers)): ?>
                <div class="empty-message">No speakers added yet.</div>
            <?php else: ?>
                <?php foreach ($speakers as $sp): ?>
                    <?php
                        $spId = (int) $sp['id'];
                        $spPhoto = trim((string) ($sp['photo'] ?? ''));
                        $spSessions = $sessionsBySpeaker[$spId] ?? [];
                    ?>
                    <div class="speaker-card">
                        <img src="../<?php echo e(resolveImagePath($spPhoto)); ?>" alt="<?php echo e($sp['full_name']); ?>">

                        <div>
                            <h3><?php echo e($sp['full_name']); ?></h3>
                            <p class="job"><?php echo e($sp['job_title']); ?></p>
                            <p class="bio"><?php echo e($sp['bio']); ?></p>
                            <div class="sessions">
                                <h4>Sessions:</h4>
                                <?php if (!empty($spSessions)): ?>
                                    <p><?php echo implode('<br>', array_map('e', $spSessions)); ?></p>
                                <?php else: ?>
                                    <p>No sessions added.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-buttons">
                            <a href="speakers.php?edit=<?php echo $spId; ?>" class="edit-btn">Edit</a>
                            <form method="POST" action="speakers.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this speaker?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="delete_id" value="<?php echo $spId; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<script src="../assets/js/speakers.js"></script>
</div>
</body>
</html>

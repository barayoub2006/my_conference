<?php
$pageTitle = 'Register for the Conference | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$registrationSuccess = false;

$old = [
    'last_name' => '',
    'first_name' => '',
    'email' => '',
    'phone' => '',
    'organization' => '',
    'category' => ''
];

$sessions = [];
$termsAccepted = false;
$programmeSessions = [];
$remainingPlaces = 0;
$maxCapacity = 0;

try {
    $programmeSessions = getProgrammeSessions($pdo);
    $remainingPlaces = getRemainingPlaces($pdo);

    $stmt = $pdo->query("
        SELECT max_capacity
        FROM conference_info
        ORDER BY id
        LIMIT 1
    ");

    $maxCapacity = (int)$stmt->fetchColumn();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errors['general'] = 'Unable to load registration information.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['last_name'] = CleanText($_POST['last_name'] ?? '');
    $old['first_name'] = CleanText($_POST['first_name'] ?? '');
    $old['email'] = CleanText($_POST['email'] ?? '');
    $old['phone'] = CleanText($_POST['phone'] ?? '');
    $old['organization'] = CleanText($_POST['organization'] ?? '');
    $old['category'] = CleanText($_POST['category'] ?? '');

    $sessions = $_POST['sessions'] ?? [];
    $termsAccepted = ($_POST['terms'] ?? '') === 'accepted';

    $validationData = [
        'last_name' => $old['last_name'],
        'first_name' => $old['first_name'],
        'email' => $old['email'],
        'phone' => $old['phone'],
        'organization' => $old['organization'],
        'category' => $old['category'],
        'terms_accepted' => $termsAccepted
    ];

    $validationErrors = validateRegistration($validationData);

    $fieldMap = [
        'First name is required.' => 'first_name',
        'Last name is required.' => 'last_name',
        'Email is required.' => 'email',
        'Invalid email format.' => 'email',
        'Phone is required.' => 'phone',
        'Invalid Algerian phone number.' => 'phone',
        'Organization is required.' => 'organization',
        'Category is required.' => 'category',
        'Invalid participant category.' => 'category',
        'You must accept the terms.' => 'terms'
    ];

    foreach ($validationErrors as $message) {
        $field = $fieldMap[$message] ?? 'general';
        $errors[$field] = $message;
    }

    if (!is_array($sessions) || empty($sessions)) {
        $sessions = [];
        $errors['sessions'] = 'Select at least one session.';
    } else {
        $sessions = array_values(array_unique($sessions));

        if (!areProgrammeSessionsValid($pdo, $sessions)) {
            $errors['sessions'] = 'One or more selected sessions do not exist.';
        }
    }

    $certificate = $_FILES['certificate'] ?? null;
    $certificatePath = null;
    $uploadedFile = null;
    $extension = '';

    if ($old['category'] === 'Student') {
        if (!$certificate || $certificate['error'] === UPLOAD_ERR_NO_FILE) {
            $errors['certificate'] = 'Enrollment certificate is required.';
        } elseif ($certificate['error'] !== UPLOAD_ERR_OK) {
            $errors['certificate'] = 'Certificate upload failed.';
        } elseif ($certificate['size'] > 2 * 1024 * 1024) {
            $errors['certificate'] = 'Maximum file size is 2 MB.';
        } else {
            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
            $extension = strtolower(pathinfo($certificate['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $allowedExtensions, true)) {
                $errors['certificate'] = 'Invalid certificate format.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($certificate['tmp_name']);
                $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/png'];

                if (!in_array($mimeType, $allowedMimeTypes, true)) {
                    $errors['certificate'] = 'Invalid certificate content.';
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            if ($old['category'] === 'Student') {
                $uploadDirectory = __DIR__ . '/uploads/certificates/';

                if (!is_dir($uploadDirectory) &&
                    !mkdir($uploadDirectory, 0755, true) &&
                    !is_dir($uploadDirectory)) {
                    throw new RuntimeException('Unable to create upload directory.');
                }

                $newFileName = bin2hex(random_bytes(16)) . '.' . $extension;
                $uploadedFile = $uploadDirectory . $newFileName;

                if (!move_uploaded_file($certificate['tmp_name'], $uploadedFile)) {
                    throw new RuntimeException('Unable to save certificate.');
                }

                $certificatePath = 'uploads/certificates/' . $newFileName;
            }

            $pdo->beginTransaction();

            $stmt = $pdo->query("
                SELECT max_capacity
                FROM conference_info
                ORDER BY id
                LIMIT 1
            ");

            $currentCapacity = $stmt->fetchColumn();

            if ($currentCapacity === false) {
                throw new RuntimeException('Conference information not found.');
            }

            $currentCapacity = (int)$currentCapacity;

            $stmt = $pdo->query("
                SELECT COUNT(*)
                FROM registrations
                WHERE status IN ('pending', 'confirmed')
            ");

            $currentRegistrations = (int)$stmt->fetchColumn();

            if ($currentRegistrations >= $currentCapacity) {
                throw new RuntimeException('REGISTRATION_FULL');
            }

            $stmt = $pdo->prepare("
                INSERT INTO registrations (
                    first_name,
                    last_name,
                    email,
                    phone,
                    organization,
                    participant_type,
                    certificate_path,
                    status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
            ");

            $stmt->execute([
                $old['first_name'],
                $old['last_name'],
                $old['email'],
                $old['phone'],
                $old['organization'],
                $old['category'],
                $certificatePath
            ]);

            $registrationId = (int)$pdo->lastInsertId();

            $linkStmt = $pdo->prepare("
                INSERT INTO registrations_sessions (
                    registration_id,
                    programme_id
                ) VALUES (?, ?)
            ");

            foreach ($sessions as $programmeId) {
                $linkStmt->execute([
                    $registrationId,
                    (int)$programmeId
                ]);
            }

            $pdo->commit();
            $registrationSuccess = true;
            $remainingPlaces = max(0, $currentCapacity - $currentRegistrations - 1);

            $old = [
                'last_name' => '',
                'first_name' => '',
                'email' => '',
                'phone' => '',
                'organization' => '',
                'category' => ''
            ];
            $sessions = [];
            $termsAccepted = false;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($uploadedFile && file_exists($uploadedFile)) {
                unlink($uploadedFile);
            }
            if ($e->getCode() === '23000') {
                $errors['email'] = 'This email is already registered.';
            } else {
                error_log($e->getMessage());
                $errors['general'] = 'Registration failed. Please try again.';
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($uploadedFile && file_exists($uploadedFile)) {
                unlink($uploadedFile);
            }
            if ($e->getMessage() === 'REGISTRATION_FULL') {
                $errors['general'] = 'Sorry, the conference is fully booked.';
                $remainingPlaces = 0;
            } else {
                error_log($e->getMessage());
                $errors['general'] = 'Registration failed. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/register.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/register.js" defer></script>

<div class="register-page-marker" data-registration-success="<?= $registrationSuccess ? '1' : '0' ?>">
    <main class="page-wrapper">
        <header class="page-header">
            <span class="section-tag">REGISTRATION</span>
            <h1>Register for the Conference</h1>
            <p>Complete the form below to reserve your place.</p>
        </header>

        <div class="registration-layout">
            <section class="register-card">
                <?php if (isset($errors['general'])): ?>
                    <p class="error-message"><?= e($errors['general']) ?></p>
                <?php endif; ?>

                <form class="register-form"
                      action=""
                      method="POST"
                      enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="lastname">LAST NAME</label>
                        <input type="text"
                               id="lastname"
                               name="last_name"
                               placeholder="Your last name"
                               value="<?= e($old['last_name']) ?>"
                               required>
                        <?php if (isset($errors['last_name'])): ?>
                            <p class="error-message"><?= e($errors['last_name']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="firstname">FIRST NAME</label>
                        <input type="text"
                               id="firstname"
                               name="first_name"
                               placeholder="Your first name"
                               value="<?= e($old['first_name']) ?>"
                               required>
                        <?php if (isset($errors['first_name'])): ?>
                            <p class="error-message"><?= e($errors['first_name']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <input type="email"
                               id="email"
                               name="email"
                               placeholder="you@example.com"
                               value="<?= e($old['email']) ?>"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <p class="error-message"><?= e($errors['email']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="phonenumber">PHONE</label>
                        <input type="tel"
                               id="phonenumber"
                               name="phone"
                               placeholder="+213 ..."
                               value="<?= e($old['phone']) ?>"
                               required>
                        <p id="phoneError" class="error-message"></p>
                        <?php if (isset($errors['phone'])): ?>
                            <p class="error-message"><?= e($errors['phone']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="organization">ORGANIZATION</label>
                        <input type="text"
                               id="organization"
                               name="organization"
                               placeholder="University / company"
                               value="<?= e($old['organization']) ?>"
                               required>
                        <p id="organizationError" class="error-message"></p>
                        <?php if (isset($errors['organization'])): ?>
                            <p class="error-message"><?= e($errors['organization']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="category">CATEGORY</label>
                        <select id="category" name="category" required>
                            <option value="">Choose category</option>
                            <option value="Student" <?= $old['category'] === 'Student' ? 'selected' : '' ?>>Student</option>
                            <option value="Professional" <?= $old['category'] === 'Professional' ? 'selected' : '' ?>>Professional</option>
                            <option value="Academic" <?= $old['category'] === 'Academic' ? 'selected' : '' ?>>Academic</option>
                        </select>
                        <?php if (isset($errors['category'])): ?>
                            <p class="error-message"><?= e($errors['category']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="sessions-group">
                        <label>SESSIONS</label>
                        <div class="sessions-box">
                            <?php if (!empty($programmeSessions)): ?>
                                <?php foreach ($programmeSessions as $session): ?>
                                    <label class="session-option">
                                        <input
                                            type="checkbox"
                                            name="sessions[]"
                                            value="<?= (int)$session['id'] ?>"
                                            <?= in_array(
                                                (string)$session['id'],
                                                array_map('strval', $sessions),
                                                true
                                            ) ? 'checked' : '' ?>
                                        >
                                        <span><?= e($session['title']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No sessions are currently available.</p>
                            <?php endif; ?>
                        </div>
                        <p id="sessionsError" class="error-message"></p>
                        <?php if (isset($errors['sessions'])): ?>
                            <p class="error-message"><?= e($errors['sessions']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div id="studentCertificate"
                         class="certificate-upload"
                         <?= $old['category'] === 'Student' ? '' : 'hidden' ?>>
                        <label for="certificate">ENROLLMENT CERTIFICATE</label>
                        <input type="file"
                               id="certificate"
                               name="certificate"
                               accept=".pdf,.jpg,.jpeg,.png"
                               <?= $old['category'] === 'Student' ? 'required' : '' ?>>
                        <p id="certificateError" class="error-message"></p>
                        <?php if (isset($errors['certificate'])): ?>
                            <p class="error-message"><?= e($errors['certificate']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-footer">
                        <label class="terms-option">
                            <input type="checkbox"
                                   id="terms"
                                   name="terms"
                                   value="accepted"
                                   <?= $termsAccepted ? 'checked' : '' ?>
                                   required>
                            <span>I accept the terms of use.</span>
                        </label>
                        <?php if (isset($errors['terms'])): ?>
                            <p class="error-message"><?= e($errors['terms']) ?></p>
                        <?php endif; ?>

                        <button type="submit" class="submit-btn">
                            Submit Registration
                            <span>→</span>
                        </button>
                    </div>
                </form>
            </section>

            <aside class="registration-sidebar">
                <div class="sidebar-section places-card">
                    <span class="sidebar-title">Remaining places</span>
                    <h2 id="remainingPlaces"><?= $remainingPlaces ?></h2>
                    <p>places available</p>
                    <div class="availability-line">
                        <span></span>
                    </div>
                </div>

                <div class="sidebar-section conference-info">
                    <h3>AI Security Conference 2026</h3>
                    <p>19–21 dec 2026</p>
                    <p>Constantine, Algeria</p>
                </div>
            </aside>
        </div>
    </main>
</div>

<?php if ($registrationSuccess): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (typeof Swal !== "undefined") {
        Swal.fire({
            icon: "success",
            title: "Registration Successful!",
            text: "Your registration has been saved with Pending status.",
            confirmButtonText: "Done",
            confirmButtonColor: "#064A9B",
            allowOutsideClick: false
        });
    } else {
        alert("Registration Successful! Your registration has been saved with Pending status.");
    }
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
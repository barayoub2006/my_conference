<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: registrations.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, first_name, last_name, organization,
            participant_type, email, phone, status,
            certificate_path
     FROM registrations
     WHERE id = :id"
);

$stmt->execute([':id' => $id]);

$participant = $stmt->fetch();

if (!$participant) {
    header('Location: registrations.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = CleanText($_POST['first_name'] ?? '');
    $lastName = CleanText($_POST['last_name'] ?? '');
    $organization = CleanText($_POST['organization'] ?? '');
    $category = CleanText($_POST['participant_type'] ?? '');
    $email = CleanText($_POST['email'] ?? '');
    $phone = CleanText($_POST['phone'] ?? '');
    $status = CleanText($_POST['status'] ?? '');

    if ($firstName === '') {
        $errors[] = 'First name is required.';
    }

    if ($lastName === '') {
        $errors[] = 'Last name is required.';
    }

    if ($organization === '') {
        $errors[] = 'Organization is required.';
    }

    if (!in_array($category, ['Student', 'Academic', 'Professional'], true)) {
        $errors[] = 'Invalid participant category.';
    }

    if (!isValidEmail($email)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    }

    if (!in_array($status, ['pending', 'confirmed', 'rejected'], true)) {
        $errors[] = 'Invalid registration status.';
    }

    if (empty($errors)) {

        try {
            $sql = "UPDATE registrations
                    SET first_name = :first_name,
                        last_name = :last_name,
                        organization = :organization,
                        participant_type = :participant_type,
                        email = :email,
                        phone = :phone,
                        status = :status
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':first_name' => $firstName,
                ':last_name' => $lastName,
                ':organization' => $organization,
                ':participant_type' => $category,
                ':email' => $email,
                ':phone' => $phone,
                ':status' => $status,
                ':id' => $id
            ]);

            header('Location: registrations.php?updated=1');
            exit;

        } catch (PDOException $e) {

            error_log('Edit registration error: ' . $e->getMessage());

            if ($e->getCode() === '23000') {
                $errors[] = 'This email address is already used by another participant.';
            } else {
                $errors[] = 'Could not update registration. Please try again.';
            }
        }
    }

    $participant['first_name'] = $firstName;
    $participant['last_name'] = $lastName;
    $participant['organization'] = $organization;
    $participant['participant_type'] = $category;
    $participant['email'] = $email;
    $participant['phone'] = $phone;
    $participant['status'] = $status;
}

$certificate = $participant['certificate_path'];

$pageTitle = 'Edit Participant Registration | AI Security Conference';
$extraAdminCss = '../assets/css/edit_registration.css';

require_once __DIR__ . '/admin_header.php';
?>

    <main class="edit-container">

        <header class="page-header">

            <div>
                <h1>Edit Participant Registration</h1>
                <p>Update participant registration information.</p>
            </div>

            <a href="registrations.php">Back to Registrations</a>

        </header>

        <section class="edit-section">

            <h2>Participant Information</h2>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form id="edit-registration-form" method="POST" action="">

                <div class="form-group">
                    <label for="first-name">First Name</label>

                    <input
                        type="text"
                        id="first-name"
                        name="first_name"
                        value="<?= e($participant['first_name']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="last-name">Last Name</label>

                    <input
                        type="text"
                        id="last-name"
                        name="last_name"
                        value="<?= e($participant['last_name']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="institution">Institution / Organization</label>

                    <input
                        type="text"
                        id="institution"
                        name="organization"
                        value="<?= e($participant['organization']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="category">Participant Category</label>

                    <select id="category" name="participant_type" required>
                        <option value="Student" <?= $participant['participant_type'] === 'Student' ? 'selected' : '' ?>>Student</option>
                        <option value="Academic" <?= $participant['participant_type'] === 'Academic' ? 'selected' : '' ?>>Academic</option>
                        <option value="Professional" <?= $participant['participant_type'] === 'Professional' ? 'selected' : '' ?>>Professional</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($participant['email']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="<?= e($participant['phone']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="status">Registration Status</label>

                    <select id="status" name="status" required>
                        <option value="pending" <?= $participant['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="confirmed" <?= $participant['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                        <option value="rejected" <?= $participant['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>

                <div class="form-group">

                    <label>Uploaded Student Certificate</label>

                    <div class="certificate-box">

                        <?php if (!empty($certificate)): ?>

                            <span id="certificate-name">
                                <?= e(basename($certificate)) ?>
                            </span>

                            <a
                                href="../<?= e(ltrim($certificate, '/')) ?>"
                                id="preview-certificate"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Preview File
                            </a>

                        <?php else: ?>

                            <span id="certificate-name">No certificate uploaded</span>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="save-btn">
                        Save Participant Changes
                    </button>

                    <a href="registrations.php" class="cancel-btn">Cancel</a>

                </div>

            </form>

        </section>

    </main>
  </div>
</body>
</html>

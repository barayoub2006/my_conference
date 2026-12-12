<?php
$pageTitle = 'Contact Us | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];

$old = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => ''
];

$messageSent = !empty($_SESSION['contact_success']);
unset($_SESSION['contact_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = CleanText($_POST['name'] ?? '');
    $old['email'] = CleanText($_POST['email'] ?? '');
    $old['subject'] = CleanText($_POST['subject'] ?? '');
    $old['message'] = CleanText($_POST['message'] ?? '');

    if (mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Name must contain at least 2 characters.';
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!isValidEmail($old['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($old['subject'] === '') {
        $errors['subject'] = 'Please enter a subject.';
    }

    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Message must contain at least 10 characters.';
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO messages_contact
                    (full_name, email, subject, message, status)
                    VALUES
                    (:full_name, :email, :subject, :message, 'unread')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':full_name' => $old['name'],
                ':email' => $old['email'],
                ':subject' => $old['subject'],
                ':message' => $old['message']
            ]);

            $_SESSION['contact_success'] = true;
            header('Location: contact.php');
            exit;
        } catch (PDOException $e) {
            error_log('Contact form error: ' . $e->getMessage());
            $errors['general'] = 'Something went wrong. Please try again later.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/contact.css">
<script src="assets/js/contact.js" defer></script>

<div class="contact-page-wrap">
    <header class="contact-header">
        <h1>Contact Us</h1>
        <p>If you have any questions or need assistance, please feel free to contact us using the form below.</p>
    </header>

    <main>
        <div class="contact-layout">
            <section class="contact-section">
                <form id="contactForm"
                      action=""
                      method="POST"
                      data-message-sent="<?= $messageSent ? '1' : '0' ?>">

                    <div class="form-group">
                        <label for="name">NAME</label>
                        <div class="field-wrapper">
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Your name"
                                value="<?= e($old['name']) ?>"
                                class="<?= isset($errors['name']) ? 'input-error' : '' ?>"
                                required
                            >
                            <small class="error-message" id="nameError"><?= e($errors['name'] ?? '') ?></small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <div class="field-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="you@example.com"
                                value="<?= e($old['email']) ?>"
                                class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                                required
                            >
                            <small class="error-message" id="emailError"><?= e($errors['email'] ?? '') ?></small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">SUBJECT</label>
                        <div class="field-wrapper">
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                placeholder="Message subject"
                                value="<?= e($old['subject']) ?>"
                                class="<?= isset($errors['subject']) ? 'input-error' : '' ?>"
                                required
                            >
                            <small class="error-message" id="subjectError"><?= e($errors['subject'] ?? '') ?></small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">MESSAGE</label>
                        <div class="field-wrapper">
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                placeholder="Write your message here..."
                                class="<?= isset($errors['message']) ? 'input-error' : '' ?>"
                                required
                            ><?= e($old['message']) ?></textarea>
                            <small class="error-message" id="messageError"><?= e($errors['message'] ?? '') ?></small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" id="sendBtn">
                            Send Message
                        </button>
                    </div>
                </form>

                <div id="formStatus" role="status" aria-live="polite">
                    <?php if (isset($errors['general'])): ?>
                        <?= e($errors['general']) ?>
                    <?php endif; ?>
                </div>
            </section>

            <section class="social-section">
                <span class="team-label">AI SECURITY</span>
                <h2>Conference Team</h2>
                <div class="contact-details">
                    <p>info@aisecurity-conf.example</p>
                    <p>Constantine, Algeria</p>
                </div>

                <div class="social-container">
                    <h3>Follow us</h3>
                    <div class="social-links">
                        <a href="https://www.linkedin.com/company/YOUR_PAGE" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                        <a href="https://www.instagram.com/YOUR_PAGE" target="_blank" rel="noopener noreferrer">Instagram</a>
                        <a href="https://x.com/YOUR_PAGE" target="_blank" rel="noopener noreferrer">X</a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <div id="successModal" class="modal-overlay">
        <div class="modal-content">
            <div class="success-icon">
                <span>&#10003;</span>
            </div>
            <h2>Message Sent!</h2>
            <h3>Thank You for Contacting Us</h3>
            <p>
                Your message has been successfully received.
                Our team will get back to you as soon as possible.
            </p>
            <button type="button" id="closeModal">
                Close
            </button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
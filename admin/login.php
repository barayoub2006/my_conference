<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isUserLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = CleanText($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } elseif (!isValidEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        if (loginUser($pdo, $email, $password)) {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Portal</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>

    <div class="login-container">

        <div class="login-left">

            <div class="brand">
                AI SECURITY
            </div>

            <div class="welcome">
                <h1>
                    Organizer<br>
                    Portal
                </h1>
                <p>
                    Manage conference content, speakers,
                    program and registrations from one secure area.
                </p>
            </div>

            <div class="left-footer">
                AI Security conference . Organizer Area
            </div>

        </div>

        <div class="login-right">

            <div class="login-form-container">

                <h2>Sign in</h2>
                <p class="subtitle">
                    Access your organizer dashboard.
                </p>

                <form action="" method="POST" id="login-form">

                    <div class="form-group">

                        <label for="email">EMAIL</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="organizer@example.com"
                            value="<?= e($email) ?>"
                            required
                        >

                        <label for="password">PASSWORD</label>
                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                class="toggle-password-btn"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                Show
                            </button>
                        </div>

                        <button type="submit">
                            Sign IN
                        </button>

                        <a href="../index.php" class="forgot-password">
                            Back to Public Site
                        </a>

                    </div>

                    <?php if ($error !== ''): ?>
                        <p id="message" class="error-message" style="color: red;">
                            <?= e($error) ?>
                        </p>
                    <?php endif; ?>

                </form>

            </div>

        </div>

    </div>

    <script src="../assets/js/login.js"></script>

</body>

</html>
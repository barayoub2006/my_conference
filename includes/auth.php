<?php


if (session_status() === PHP_SESSION_NONE) {

    // Enable strict session ID mode
    ini_set('session.use_strict_mode', '1');

    // Accept session IDs through cookies only
    ini_set('session.use_only_cookies', '1');

    // Detect HTTPS connection
    $isHttps = isset($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off';

    // Configure session cookie security
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}


function loginUser(PDO $pdo, string $email, string $password): bool {

    // Retrieve user information
    $sql = "SELECT id, email, password, first_name, last_name, role
            FROM users
            WHERE email = :email
            LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'email' => trim($email)
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check whether the user exists
    if (!$user) {
        return false;
    }

    if (!in_array($user['role'], ['admin', 'organizer'], true)) {
        return false;
    }

    $storedPassword = $user['password'];

    // Determine whether the stored password is hashed
    $passwordInfo = password_get_info($storedPassword);

    if ($passwordInfo['algo'] !== null) {

        // Password is already hashed
        if (!password_verify($password, $storedPassword)) {
            return false;
        }

        // Check whether the hash needs updating
        if (password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {

            $newHash = password_hash($password, PASSWORD_DEFAULT);

            // Update the database
            $update = $pdo->prepare(
                "UPDATE users SET password = :password WHERE id = :id"
            );

            $update->execute([
                'password' => $newHash,
                'id' => $user['id']
            ]);
        }

    } else {

        // LEGACY PASSWORD MIGRATION:
        // Compare the old plain-text password
        if (!hash_equals($storedPassword, $password)) {
            return false;
        }

        // Generate a secure password hash
        $newHash = password_hash($password, PASSWORD_DEFAULT);

        // Automatically update the database
        $update = $pdo->prepare(
            "UPDATE users SET password = :password WHERE id = :id"
        );

        $update->execute([
            'password' => $newHash,
            'id' => $user['id']
        ]);
    }

    // Regenerate session ID after successful login
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];

    $_SESSION['user_name'] =
        $user['first_name'] . ' ' . $user['last_name'];

    $_SESSION['user_role'] = $user['role'];

    return true;
}


function isUserLoggedIn(): bool {

    return isset($_SESSION['user_id']);
}

function requireLogin(): void {

    if (!isUserLoggedIn()) {

        header('Location: login.php');
        exit;
    }
}


function logoutUser(): void {

    // Clear session variables
    $_SESSION = [];

    // Delete the session cookie
    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite']
            ]
        );
    }

    // Destroy the server-side session
    session_destroy();
}

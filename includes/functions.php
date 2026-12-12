
<?php

function CleanText($data) {
    if (!is_string($data)) {
        return '';
    }

    return trim($data);
}

function e($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateRegistration($data) {
    $errors = [];

    // First name
    if (empty(CleanText($data['first_name'] ?? ''))) {
        $errors[] = "First name is required.";
    }

    // Last name
    if (empty(CleanText($data['last_name'] ?? ''))) {
        $errors[] = "Last name is required.";
    }

    // Email
    $email = CleanText($data['email'] ?? '');

    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!isValidEmail($email)) {
        $errors[] = "Invalid email format.";
    }

    // Phone
    $phone = CleanText($data['phone'] ?? '');

    if ($phone === '') {
        $errors[] = "Phone is required.";
    } elseif (!preg_match('/^(\+213|213|0)(5|6|7)[0-9]{8}$/', $phone)) {
        $errors[] = "Invalid Algerian phone number.";
    }

    // Organization
    if (empty(CleanText($data['organization'] ?? ''))) {
        $errors[] = "Organization is required.";
    }

    // Category
    $category = CleanText($data['category'] ?? '');
    $allowedCategories = ['Student', 'Professional', 'Academic'];

    if ($category === '') {
        $errors[] = "Category is required.";
    } elseif (!in_array($category, $allowedCategories, true)) {
        $errors[] = "Invalid participant category.";
    }

    // Terms
    if (empty($data['terms_accepted'])) {
        $errors[] = "You must accept the terms.";
    }

    return $errors;
}

function getRemainingPlaces($pdo) {

    $sql = "SELECT max_capacity
            FROM conference_info
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $capacity = $stmt->fetchColumn();

    if ($capacity === false) {
        return 0;
    }

    $sql = "SELECT COUNT(*)
            FROM registrations
            WHERE status IN ('pending', 'confirmed')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $registered = $stmt->fetchColumn();

    return max(0, (int)$capacity - (int)$registered);
}

function getProgrammeSessions($pdo) {

    $sql = "SELECT id, day_label, day_date, start_time,
                   end_time, title, speaker_name, room
            FROM programme
            ORDER BY day_date, start_time";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

function areProgrammeSessionsValid($pdo, $sessionIds) {

    if (!is_array($sessionIds) || empty($sessionIds)) {
        return false;
    }

    $sessionIds = array_unique(array_filter(
        $sessionIds,
        function ($id) {
            return filter_var($id, FILTER_VALIDATE_INT) !== false
                && (int)$id > 0;
        }
    ));

    if (empty($sessionIds)) {
        return false;
    }

    $placeholders = implode(',', array_fill(0, count($sessionIds), '?'));

    $sql = "SELECT COUNT(*)
            FROM programme
            WHERE id IN ($placeholders)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_values($sessionIds));

    return (int)$stmt->fetchColumn() === count($sessionIds);
}

/**
 * Resolve a relative image path on disk, falling back to the placeholder SVG when missing.
 */
function resolveImagePath($relativePath, $fallback = 'assets/placeholder.svg') {
    $clean = ltrim(trim((string)$relativePath), '/');
    if ($clean !== '' && is_file(__DIR__ . '/../' . $clean)) {
        return $clean;
    }
    return $fallback;
}

?>

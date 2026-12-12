<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json; charset=utf-8');

    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid message ID.'
        ]);
        exit;
    }

    try {

        if ($action === 'mark_read') {

            $stmt = $pdo->prepare(
                "UPDATE messages_contact
                 SET status = 'read'
                 WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            echo json_encode(['success' => true]);
            exit;
        }

        if ($action === 'delete') {

            $stmt = $pdo->prepare(
                "DELETE FROM messages_contact WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Message not found.'
                ]);
                exit;
            }

            echo json_encode(['success' => true]);
            exit;
        }

        echo json_encode([
            'success' => false,
            'message' => 'Invalid action.'
        ]);
        exit;

    } catch (PDOException $e) {

        error_log('Messages management error: ' . $e->getMessage());

        echo json_encode([
            'success' => false,
            'message' => 'Database operation failed.'
        ]);
        exit;
    }
}

$stmt = $pdo->query(
    "SELECT id, full_name, email, subject, message, status, created_at
     FROM messages_contact
     ORDER BY created_at DESC"
);

$messages = $stmt->fetchAll();

$totalMessages = count($messages);

$unreadMessages = 0;
$readMessages = 0;

foreach ($messages as $message) {
    if ($message['status'] === 'unread') {
        $unreadMessages++;
    } elseif ($message['status'] === 'read') {
        $readMessages++;
    }
}

$pageTitle = 'Messages Management | AI Security Conference';
$extraAdminCss = '../assets/css/messages.css';
$extraAdminHead = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">';

require_once __DIR__ . '/admin_header.php';
?>

    <main class="messages-page">

        <header class="page-header">
            <div>
                <h1>Messages Management</h1>
                <p>View, search and manage messages received through the contact form.</p>
            </div>
        </header>

        <section class="messages-stats">

            <div class="stat-card">
                <div class="stat-icon total-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <h3>Total Messages</h3>
                    <p><?= $totalMessages ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon unread-icon">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <div>
                    <h3>Unread Messages</h3>
                    <p><?= $unreadMessages ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon read-icon">
                    <i class="fa-solid fa-envelope-circle-check"></i>
                </div>
                <div>
                    <h3>Read Messages</h3>
                    <p><?= $readMessages ?></p>
                </div>
            </div>

        </section>

        <section class="messages-container">

            <div class="section-header">
                <div>
                    <h2>Inbox</h2>
                    <p>All messages received from visitors.</p>
                </div>

                <span class="messages-count">
                    <?= $totalMessages ?> Messages
                </span>
            </div>

            <div class="messages-toolbar">

                <div class="search-box">
                    <label for="search-input">Search Messages</label>
                    <input
                        type="search"
                        id="search-input"
                        placeholder="Search by name, email or subject..."
                    >
                </div>

                <div class="filter-box">
                    <label for="status-filter">Message Status</label>
                    <select id="status-filter">
                        <option value="all">All Messages</option>
                        <option value="Unread">Unread</option>
                        <option value="Read">Read</option>
                    </select>
                </div>

                <div class="filter-button">
                    <button type="button" id="filter-btn">Filter</button>
                </div>

            </div>

            <div class="table-wrapper">

                <table class="messages-table" id="messages-table">

                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Date Received</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="messages-body">

                        <?php foreach ($messages as $message): ?>

                            <?php
                            $displayStatus = ucfirst($message['status']);
                            $messageDate = date(
                                'Y-m-d',
                                strtotime($message['created_at'])
                            );
                            ?>

                            <tr
                                data-id="<?= (int)$message['id'] ?>"
                                data-message="<?= e($message['message']) ?>"
                            >

                                <td>
                                    <div class="sender-info">

                                        <div class="sender-avatar">
                                            <?= e(strtoupper(mb_substr($message['full_name'], 0, 1))) ?>
                                        </div>

                                        <div>
                                            <strong><?= e($message['full_name']) ?></strong>
                                            <span><?= e($message['email']) ?></span>
                                        </div>

                                    </div>
                                </td>

                                <td class="subject-cell">
                                    <?= e($message['subject']) ?>
                                </td>

                                <td><?= e($messageDate) ?></td>

                                <td>
                                    <span class="status-badge <?= e($message['status']) ?>">
                                        <?= e($displayStatus) ?>
                                    </span>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="view-btn"
                                        data-id="<?= (int)$message['id'] ?>"
                                    >
                                        View
                                    </button>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <div class="empty-state" id="empty-state" <?= empty($messages) ? '' : 'hidden' ?>>
                    <i class="fa-regular fa-envelope"></i>
                    <h3>No messages found</h3>
                    <p>There are no messages matching your search.</p>
                </div>

            </div>

        </section>

    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/messages.js"></script>
  </div>
</body>
</html>

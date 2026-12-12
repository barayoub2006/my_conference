<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid registration ID.']);
        exit;
    }

    try {
        if ($action === 'update_status') {
            $status = $_POST['status'] ?? '';
            $allowedStatuses = ['pending', 'confirmed', 'rejected'];

            if (!in_array($status, $allowedStatuses, true)) {
                echo json_encode(['success' => false, 'message' => 'Invalid status.']);
                exit;
            }

            $stmt = $pdo->prepare(
                "UPDATE registrations SET status = :status WHERE id = :id"
            );

            $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);

            echo json_encode(['success' => true]);
            exit;
        }

        if ($action === 'delete') {
            $stmt = $pdo->prepare(
                "DELETE FROM registrations WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 0) {
                echo json_encode(['success' => false, 'message' => 'Registration not found.']);
                exit;
            }

            echo json_encode(['success' => true]);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        exit;

    } catch (PDOException $e) {
        error_log('Registration management error: ' . $e->getMessage());

        echo json_encode([
            'success' => false,
            'message' => 'Database operation failed.'
        ]);
        exit;
    }
}

$stmt = $pdo->query(
    "SELECT id, first_name, last_name, email, phone,
            organization, participant_type, certificate_path,
            status, created_at
     FROM registrations
     ORDER BY created_at DESC"
);

$registrations = $stmt->fetchAll();

$pageTitle = 'Registrations Management | AI Security Conference';
$extraAdminCss = '../assets/css/registrations.css';

require_once __DIR__ . '/admin_header.php';
?>

    <main class="registrations-container">

        <header class="page-header">
            <div>
                <h1>Registrations Management</h1>
                <p>Manage, search, filter and update participant registrations.</p>
            </div>

            <button type="button" id="export-btn">
                Export CSV
            </button>
        </header>

        <section class="filters-section">

            <div class="search-box">
                <label for="search-input">Search Participants</label>

                <input
                    type="search"
                    id="search-input"
                    placeholder="Search by name, email or institution..."
                >
            </div>

            <div class="filter-group">

                <div>
                    <label for="category-filter">Category</label>

                    <select id="category-filter">
                        <option value="all">All Categories</option>
                        <option value="Student">Student</option>
                        <option value="Academic">Academic</option>
                        <option value="Professional">Professional</option>
                    </select>
                </div>

                <div>
                    <label for="status-filter">Registration Status</label>

                    <select id="status-filter">
                        <option value="all">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

            </div>

            <div class="filter-button">
                <button type="button" id="filter-btn">Filter</button>
            </div>

        </section>

        <section class="table-section">

            <h2>Registered Participants</h2>

            <table id="registrations-table">

                <thead>
                    <tr>
                        <th>Participant</th>
                        <th>Institution & Role</th>
                        <th>Certificate</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="registrations-body">

                    <?php foreach ($registrations as $participant): ?>

                        <?php
                        $fullName = $participant['first_name'] . ' ' . $participant['last_name'];
                        $status = strtolower($participant['status']);
                        $certificate = $participant['certificate_path'];
                        ?>

                        <tr
                            data-id="<?= (int)$participant['id'] ?>"
                            data-name="<?= e($fullName) ?>"
                            data-email="<?= e($participant['email']) ?>"
                            data-institution="<?= e($participant['organization']) ?>"
                            data-category="<?= e($participant['participant_type']) ?>"
                            data-phone="<?= e($participant['phone']) ?>"
                            data-status="<?= e($status) ?>"
                        >

                            <td>
                                <strong><?= e($fullName) ?></strong><br>
                                <?= e($participant['email']) ?>
                            </td>

                            <td>
                                <?= e($participant['organization']) ?><br>
                                <span><?= e($participant['participant_type']) ?></span>
                            </td>

                            <td>
                                <?php if (!empty($certificate)): ?>
                                    <a
                                        href="../<?= e(ltrim($certificate, '/')) ?>"
                                        class="certificate-link"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        View File
                                    </a>
                                <?php else: ?>
                                    No file
                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="status <?= e($status) ?>">
                                    <?= e(ucfirst($status)) ?>
                                </span>
                            </td>

                            <td>
                                <button type="button" class="confirm-btn">Confirm</button>
                                <button type="button" class="reject-btn">Reject</button>

                                <a
                                    href="edit_registration.php?id=<?= (int)$participant['id'] ?>"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>

                                <button type="button" class="delete-btn">Delete</button>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <?php if (empty($registrations)): ?>
                <p class="empty-state">No registrations found.</p>
            <?php endif; ?>

        </section>

    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/registrations.js"></script>
  </div>
</body>
</html>

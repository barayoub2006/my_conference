<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$pageTitle = 'Admin Dashboard | AI Security Conference';

$stats = [
    'total' => 0,
    'confirmed' => 0,
    'pending' => 0,
    'rejected' => 0,
    'max_capacity' => 100,
    'remaining_places' => 80,
];

$latestRegistrations = [];

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmtCap = $pdo->query("SELECT * FROM `conference_info` ORDER BY id ASC LIMIT 1");
        $confRow = $stmtCap ? $stmtCap->fetch(PDO::FETCH_ASSOC) : false;
        if ($confRow) {
            $cap = (int) ($confRow['max_capacity'] ?? $confRow['capacity'] ?? $confRow['total_seats'] ?? 100);
            if ($cap > 0) {
                $stats['max_capacity'] = $cap;
            }
        }

        $regTable = null;
        foreach (['registrations', 'inscriptions'] as $candidateTable) {
            $stmtCheck = $pdo->prepare("SHOW TABLES LIKE :tbl");
            $stmtCheck->execute([':tbl' => $candidateTable]);
            if ($stmtCheck->fetch()) {
                $regTable = $candidateTable;
                break;
            }
        }

        if ($regTable !== null) {
            $stmtCounts = $pdo->query("
                SELECT
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN LOWER(status) IN ('confirmed', 'confirmé', 'approved') THEN 1 ELSE 0 END) AS confirmed_count,
                    SUM(CASE WHEN LOWER(status) IN ('pending', 'en attente') OR status IS NULL OR status = '' THEN 1 ELSE 0 END) AS pending_count,
                    SUM(CASE WHEN LOWER(status) IN ('rejected', 'refusé', 'cancelled') THEN 1 ELSE 0 END) AS rejected_count
                FROM `{$regTable}`
            ");
            $rowCounts = $stmtCounts ? $stmtCounts->fetch(PDO::FETCH_ASSOC) : false;

            if ($rowCounts) {
                $stats['total'] = (int) ($rowCounts['total_count'] ?? 0);
                $stats['confirmed'] = (int) ($rowCounts['confirmed_count'] ?? 0);
                $stats['pending'] = (int) ($rowCounts['pending_count'] ?? 0);
                $stats['rejected'] = (int) ($rowCounts['rejected_count'] ?? 0);
            }

            if ($regTable === 'registrations' && function_exists('getRemainingPlaces')) {
                $stats['remaining_places'] = getRemainingPlaces($pdo);
            } elseif ($stats['total'] > 0 || $stats['confirmed'] > 0) {
                $stats['remaining_places'] = max(0, $stats['max_capacity'] - $stats['confirmed']);
            } else {
                $stats['remaining_places'] = min($stats['max_capacity'], 80);
            }

            $stmtLatest = $pdo->query("SELECT * FROM `{$regTable}` ORDER BY id DESC LIMIT 5");
            $latestRegistrations = $stmtLatest ? $stmtLatest->fetchAll(PDO::FETCH_ASSOC) : [];
        } else {
            $stats['remaining_places'] = min($stats['max_capacity'], 80);
        }
    } catch (Throwable $e) {
        error_log('Dashboard stats error: ' . $e->getMessage());
    }
}

require_once __DIR__ . '/admin_header.php';
?>

    <main class="admin-main">
      <header class="admin-topbar">
        <div>
          <span class="section-tag">Organizer Area · Dashboard Home</span>
          <h1 class="admin-title">Welcome to the Organizer Dashboard</h1>
          <p class="admin-subtitle">Overview of registrations, remaining conference capacity, and quick management tools.</p>
        </div>

        <div class="admin-top-actions">
          <a href="organizers.php" class="btn-secondary btn-sm">Organizers</a>
          <a href="org-program.php" class="btn-secondary btn-sm">Manage Program</a>
          <a href="registrations.php" class="btn-primary btn-sm">Manage Registrations</a>
        </div>
      </header>

      <section class="stats-grid" aria-label="Registration Statistics">
        <article class="stat-card">
          <span class="stat-label">Total Registrants</span>
          <div class="stat-value"><?php echo (int) $stats['total']; ?></div>
          <span class="stat-note">All submitted registrations</span>
        </article>

        <article class="stat-card stat-confirmed">
          <span class="stat-label">Confirmed</span>
          <div class="stat-value"><?php echo (int) $stats['confirmed']; ?></div>
          <span class="stat-note">Approved participants</span>
        </article>

        <article class="stat-card stat-pending">
          <span class="stat-label">Pending</span>
          <div class="stat-value"><?php echo (int) $stats['pending']; ?></div>
          <span class="stat-note">Awaiting verification</span>
        </article>

        <article class="stat-card stat-rejected">
          <span class="stat-label">Rejected</span>
          <div class="stat-value"><?php echo (int) $stats['rejected']; ?></div>
          <span class="stat-note">Declined applications</span>
        </article>

        <article class="stat-card stat-places">
          <span class="stat-label">Remaining Places</span>
          <div class="stat-value"><?php echo (int) $stats['remaining_places']; ?> <span>/ <?php echo (int) $stats['max_capacity']; ?></span></div>
          <span class="stat-note">Available conference seats</span>
        </article>
      </section>

      <section class="dashboard-split">
        <article class="dash-panel">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Registrations Breakdown</h2>
              <p class="panel-sub">Distribution across confirmation statuses and seat occupancy</p>
            </div>
          </div>

          <?php
            $safeTotal = max(1, (int) $stats['total']);
            $pctConfirmed = round(((int) $stats['confirmed'] / $safeTotal) * 100);
            $pctPending = round(((int) $stats['pending'] / $safeTotal) * 100);
            $pctRejected = round(((int) $stats['rejected'] / $safeTotal) * 100);
            $pctSeats = round(((int) $stats['confirmed'] / max(1, (int) $stats['max_capacity'])) * 100);
          ?>

          <div class="progress-stack">
            <div class="progress-item">
              <div class="progress-meta">
                <span>Confirmed Registrations</span>
                <strong><?php echo (int) $stats['confirmed']; ?> (<?php echo (int) $pctConfirmed; ?>%)</strong>
              </div>
              <div class="progress-track"><div class="progress-fill fill-cyan" style="width: <?php echo (int) $pctConfirmed; ?>%;"></div></div>
            </div>

            <div class="progress-item">
              <div class="progress-meta">
                <span>Pending Verification</span>
                <strong><?php echo (int) $stats['pending']; ?> (<?php echo (int) $pctPending; ?>%)</strong>
              </div>
              <div class="progress-track"><div class="progress-fill fill-amber" style="width: <?php echo (int) $pctPending; ?>%;"></div></div>
            </div>

            <div class="progress-item">
              <div class="progress-meta">
                <span>Rejected</span>
                <strong><?php echo (int) $stats['rejected']; ?> (<?php echo (int) $pctRejected; ?>%)</strong>
              </div>
              <div class="progress-track"><div class="progress-fill fill-red" style="width: <?php echo (int) $pctRejected; ?>%;"></div></div>
            </div>

            <div class="progress-item">
              <div class="progress-meta">
                <span>Seats Occupied (Capacity)</span>
                <strong><?php echo (int) $stats['confirmed']; ?> / <?php echo (int) $stats['max_capacity']; ?> (<?php echo (int) $pctSeats; ?>%)</strong>
              </div>
              <div class="progress-track"><div class="progress-fill fill-blue" style="width: <?php echo min(100, (int) $pctSeats); ?>%;"></div></div>
            </div>
          </div>
        </article>

        <article class="dash-panel">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Latest Registrations</h2>
              <p class="panel-sub">Most recent participants registered</p>
            </div>
            <a href="registrations.php" class="panel-link">View All &rarr;</a>
          </div>

          <?php if (!empty($latestRegistrations)): ?>
            <div class="latest-list">
              <?php foreach ($latestRegistrations as $reg): ?>
                <?php
                  $fullName = trim(($reg['first_name'] ?? '') . ' ' . ($reg['last_name'] ?? ''));
                  if ($fullName === '') {
                      $fullName = $reg['full_name'] ?? ($reg['name'] ?? 'Participant');
                  }
                  $category = $reg['participant_type'] ?? ($reg['category'] ?? ($reg['role'] ?? 'Participant'));
                  $org = $reg['organization'] ?? ($reg['institution'] ?? '');
                  $statusRaw = strtolower(trim((string) ($reg['status'] ?? 'pending')));
                  $badgeClass = 'badge-pending';
                  $statusLabel = 'Pending';
                  if (in_array($statusRaw, ['confirmed', 'confirmé', 'approved'], true)) {
                      $badgeClass = 'badge-confirmed';
                      $statusLabel = 'Confirmed';
                  } elseif (in_array($statusRaw, ['rejected', 'refusé', 'cancelled'], true)) {
                      $badgeClass = 'badge-rejected';
                      $statusLabel = 'Rejected';
                  }
                  $parts = preg_split('/\s+/', $fullName);
                  $initials = strtoupper(substr($parts[0] ?? 'P', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'A'), 0, 1));
                ?>
                <div class="latest-row">
                  <div class="latest-user">
                    <span class="latest-avatar"><?php echo e($initials); ?></span>
                    <div>
                      <div class="latest-name"><?php echo e($fullName); ?></div>
                      <div class="latest-meta">
                        <?php echo e($category); ?>
                        <?php if ($org !== ''): ?> · <?php echo e($org); ?><?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <span class="status-badge <?php echo e($badgeClass); ?>"><?php echo e($statusLabel); ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="empty-note">No registrations recorded yet. New submissions from <code>register.php</code> will appear here automatically.</p>
          <?php endif; ?>
        </article>
      </section>
    </main>
  </div>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>

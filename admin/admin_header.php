<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($pageTitle)) {
    $pageTitle = 'Organizer Portal | AI Security Conference';
}
$currentAdminPage = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <?php if (!empty($extraAdminCss)): ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($extraAdminCss, ENT_QUOTES, 'UTF-8'); ?>">
  <?php endif; ?>
  <?php if (!empty($extraAdminHead)): ?>
    <?php echo $extraAdminHead; ?>
  <?php endif; ?>
  <style>
    .admin-top-header {
      position: sticky;
      top: 0;
      z-index: 950;
      background: rgba(5, 13, 24, 0.96);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border-glow);
      padding: 14px clamp(18px, 3.5vw, 44px);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
    }
    .admin-header-nav {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 6px;
    }
    .admin-header-link {
      padding: 8px 13px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 700;
      color: var(--text-soft);
      border: 1px solid transparent;
      text-decoration: none;
      transition: 0.2s ease;
    }
    .admin-header-link:hover {
      color: #FFFFFF;
      background: rgba(34, 211, 238, 0.12);
      border-color: rgba(34, 211, 238, 0.28);
    }
    .admin-header-link.is-active {
      color: #03101C;
      background: linear-gradient(135deg, #38BDF8, #22D3EE);
    }
    .admin-header-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .admin-body .admin-shell {
      flex-direction: column;
    }
  </style>
</head>
<body class="admin-body">
  <div class="admin-shell">
    <header class="admin-top-header" aria-label="Organizer Navigation">
      <a href="dashboard.php" class="brand-box">
        <span class="brand-mark">AI</span>
        <div>
          <div class="brand-title">AI SECURITY</div>
          <div class="brand-sub">Organizer Portal</div>
        </div>
      </a>

      <nav class="admin-header-nav">
        <a href="dashboard.php" class="admin-header-link <?php echo $currentAdminPage === 'dashboard.php' ? 'is-active' : ''; ?>">Dashboard Home</a>
        <a href="org-program.php" class="admin-header-link <?php echo $currentAdminPage === 'org-program.php' ? 'is-active' : ''; ?>">Program</a>
        <a href="speakers.php" class="admin-header-link <?php echo $currentAdminPage === 'speakers.php' ? 'is-active' : ''; ?>">Speakers</a>
        <a href="organizers.php" class="admin-header-link <?php echo $currentAdminPage === 'organizers.php' ? 'is-active' : ''; ?>">Organizers</a>
        <a href="registrations.php" class="admin-header-link <?php echo $currentAdminPage === 'registrations.php' ? 'is-active' : ''; ?>">Registrations</a>
        <a href="messages.php" class="admin-header-link <?php echo $currentAdminPage === 'messages.php' ? 'is-active' : ''; ?>">Messages</a>
      </nav>

      <div class="admin-header-actions">
        <a href="../index.php" class="btn-secondary btn-sm">Public Home &rarr;</a>
        <a href="logout.php" class="btn-primary btn-sm">Logout</a>
      </div>
    </header>
<?php
if (!isset($pageTitle)) {
    $pageTitle = 'AI Security Conference 2027';
}
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="stylesheet" href="assets/css/main.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
  <script src="assets/js/main.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="page-wrap header-inner">
      <a href="index.php" class="brand-box">
        <span class="brand-mark">AI</span>
        <span class="brand-title">AI SECURITY CONFERENCE</span>
      </a>

      <button type="button" id="navToggle" class="menu-toggle" aria-expanded="false">
        Menu
      </button>

      <nav aria-label="Primary Navigation">
        <ul id="navMenu" class="nav-menu">
          <li><a href="index.php" class="nav-link <?php echo $currentPage === 'index.php' ? 'is-active' : ''; ?>">Home</a></li>
          <li><a href="program.php" class="nav-link <?php echo $currentPage === 'program.php' ? 'is-active' : ''; ?>">Program</a></li>
          <li><a href="speakers.php" class="nav-link <?php echo $currentPage === 'speakers.php' ? 'is-active' : ''; ?>">Speakers</a></li>
          <li><a href="venue.php" class="nav-link <?php echo $currentPage === 'venue.php' ? 'is-active' : ''; ?>">Venue</a></li>
          <li><a href="faq.php" class="nav-link <?php echo $currentPage === 'faq.php' ? 'is-active' : ''; ?>">FAQ</a></li>
          <li><a href="gallery.php" class="nav-link <?php echo $currentPage === 'gallery.php' ? 'is-active' : ''; ?>">Gallery</a></li>
          <li><a href="contact.php" class="nav-link <?php echo $currentPage === 'contact.php' ? 'is-active' : ''; ?>">Contact</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="admin/login.php" class="btn-secondary btn-header">Admin Login</a>
        <a href="register.php" class="btn-primary btn-header">Register Now</a>
      </div>
    </div>
  </header>

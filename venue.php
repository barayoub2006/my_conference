<?php
$pageTitle = 'Venue | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/venue.css">

    <section class="venue-container">

        <div class="venue-info">

            <span class="section-label">THE VENUE</span>

            <h1>University of Constantine 2</h1>

            <p class="venue-description">
                The conference will take place at the Computer Science
                Department (NTIC), University of Constantine 2.
                A modern academic environment dedicated to innovation,
                technology and scientific exchange.
            </p>

            <div class="venue-feature">
                <span class="feature-icon">📍</span>
                <p>New City Ali Mendjeli, Constantine, Algeria</p>
            </div>

            <div class="venue-feature">
                <span class="feature-icon">🎓</span>
                <p>Computer Science Department (NTIC)</p>
            </div>

            <a href="https://www.google.com/maps/place/University+of+Constantine+2/@36.365,6.614,15z/"
               target="_blank"
               rel="noopener noreferrer"
               class="directions-btn">
                Get Directions →
            </a>

        </div>

        <div class="venue-image">
            <img src="<?= e(resolveImagePath('images/ntic.jpg')) ?>" alt="Venue Image">
        </div>

    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
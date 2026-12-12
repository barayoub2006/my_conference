<?php
$pageTitle = 'Conference Gallery | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/gallery.css">

    <section class="gallery-container">

        <header class="gallery-header">
            <h1>Conference Gallery</h1>
            <p>
                Explore moments from our conferences, workshops,
                presentations and activities.
            </p>
        </header>

        <section class="gallery-grid">

            <div class="gallery-item">
                <img src="<?= e(resolveImagePath('images/opening-ceremony.png')) ?>" alt="Conference opening ceremony">
                <div class="image-caption">
                    <h3>Opening Ceremony</h3>
                    <p>The beginning of our conference.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="<?= e(resolveImagePath('images/expert-presentation.png')) ?>" alt="Speaker giving a presentation">
                <div class="image-caption">
                    <h3>Expert Presentations</h3>
                    <p>Sharing knowledge and new ideas.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="<?= e(resolveImagePath('images/our-audiane.png')) ?>" alt="Conference audience">
                <div class="image-caption">
                    <h3>Our Audience</h3>
                    <p>Participants attending the conference.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="<?= e(resolveImagePath('images/workshops.png')) ?>" alt="Students working together">
                <div class="image-caption">
                    <h3>Workshops</h3>
                    <p>Learning through practical activities.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="<?= e(resolveImagePath('images/group-discussion.png')) ?>" alt="Conference discussion">
                <div class="image-caption">
                    <h3>Group Discussions</h3>
                    <p>Exchanging opinions and experiences.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="<?= e(resolveImagePath('images/networking.png')) ?>" alt="Conference participants networking">
                <div class="image-caption">
                    <h3>Networking</h3>
                    <p>Building connections and collaborations.</p>
                </div>
            </div>

        </section>

    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
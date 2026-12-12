<?php
$pageTitle = 'Speakers | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/speakers.css">

    <section class="speakers-container">

        <section class="speakers-header">
            <h1>Our Speakers</h1>
            <p>
                Meet the experts and innovators sharing their
                knowledge and experiences in this conference.
            </p>
        </section>

        <section class="speakers-grid">

            <div class="speaker" id="speaker1">
            <img src="<?= e(resolveImagePath('images/amir.png')) ?>" alt="Speaker">
            <div class="speaker-details">
                <h2 class="full_name" >amireche amir ibrahim</h2>
                <h3 class="job_title">orgnazire and content creator</h3>
                <p class="bio">
                    helped building this conference site ,a skilled web developer and a passionate content creator  .
                </p>
                <div class="sessions">
                    <h4>Sessions:</h4>
                    <ul>
                        <li>Opening Ceremony</li>
                    </ul>
                </div>
            </div>
            </div>

             <div class="speaker" id="speaker2">
            <img src="<?= e(resolveImagePath('images/jalil.png')) ?>" alt="Speaker">
            <div class="speaker-details">
                <h2 class="full_name" >smassel abdeljallil</h2>
                <h3 class="job_title">skilled web developer</h3>
                <p class="bio">
                    a skilled  web devoloper specialist in backend development , with a passion for creating innovative web applications.
                </p>
                <div class="sessions">
                    <h4>Sessions:</h4>
                    <ul>
                        <li>Advanced JavaScript Techniques</li>
                        <li>Workshop PHP and SQL</li>
                    </ul>
                </div>
            </div>
             </div>

             <div class="speaker" id="speaker3">
            <img src="<?= e(resolveImagePath('images/yacine.png')) ?>" alt="Speaker">
            <div class="speaker-details">
                <h2 class="full_name" >knasse wail yacine</h2>
                <h3 class="job_title">uni 2 student</h3>
                <p class="bio">
                   a passionate student interested in web development and artificial intelligence.
                </p>
                <div class="sessions">
                    <h4>Sessions:</h4>
                    <ul>
                        <li>Vibecoding and AI tools</li>
                        <li>Workshop AI</li>
                    </ul>
                </div>
            </div>
             </div>

             <div class="speaker" id="speaker4">
            <img src="<?= e(resolveImagePath('images/benali.png')) ?>" alt="Speaker">
            <div class="speaker-details">
                <h2 class="full_name" >Dr. Ahmed Benali</h2>
                <h3 class="job_title">Computer Science Professor</h3>
                <p class="bio">
                    a web developer and researcher with expertise in cybersecurity and software engineering.
                </p>
                <div class="sessions">
                    <h4>Sessions:</h4>
                    <ul>
                        <li>Security in Web Development</li>
                    </ul>
                </div>
            </div>
            </div>

             <div class="speaker" id="speaker5">
            <img src="<?= e(resolveImagePath('images/nafaa.png')) ?>" alt="Speaker">
            <div class="speaker-details">
                <h2 class="full_name" >nafea0_3</h2>
                <h3 class="job_title">uni 2 student</h3>
                <p class="bio">
                    a passionate student  expert in python programming .
                </p>
                <div class="sessions">
                    <h4>Sessions:</h4>
                    <ul>
                        <li> Workshop Python</li>
                        <li>Python Techniques</li>
                    </ul>
                </div>
            </div>
            </div>

             <div class="speaker" id="speaker6">
            <img src="<?= e(resolveImagePath('images/amin.jpg')) ?>" alt="Speaker">
            <div class="speaker-details">
                <h2 class="full_name" >Benkmache Amine</h2>
                <h3 class="job_title">uni 2 student</h3>
                <p class="bio">
                    a passionate student and expert in cyber security and ethical hacking.
                </p>
                <div class="sessions">
                    <h4>Sessions:</h4>
                    <ul>
                        <li>Python efficiency in cyber security</li>
                    </ul>
                </div>
            </div>
            </div>

        </section>

    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$pageTitle = 'FAQ | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="assets/css/faq.css">

    <section class="faq-container">
        <section class="faq-header">
            <h1>Frequently Asked Questions</h1>
            <p>
                Find answers to common questions about our conference, registration, and more.
            </p>
        </section>
        <section class="faq-content">

            <div class="faq-question">
                <h3>How can I register for the conference?</h3>
                <span class="faq-icon">+</span>
             </div>
            <div class="faq-answer">
                <p>
                    You can register by visiting the Registration page
                    and completing the registration form.
                </p>
            </div>

            <div class="faq-question">
                <h3>Is participation free?</h3>
                <span class="faq-icon">+</span>
             </div>
            <div class="faq-answer">
                <p>
                    Yes, participation in the conference is free for all attendees.
                    however, registration is required.
                </p>
            </div>

            <div class="faq-question">
                <h3>Who can participate in the conference?</h3>
                <span class="faq-icon">+</span>
             </div>
            <div class="faq-answer">
                <p>
                    students, professionals, and researchers.
                    The conference is open to anyone interested in the topic.
                    Registration is required to attend.
                </p>
            </div>

            <div class="faq-question">
                <h3>Will presentation materials be available after the conference?</h3>
                <span class="faq-icon">+</span>
             </div>
            <div class="faq-answer">
                <p>
                    Yes, presentation materials and other relevant resources ,
                    may be shared with registered participants after the conference.
                </p>
            </div>

            <div class="faq-question">
                <h3>Can I attend only one day of the conference?</h3>
                <span class="faq-icon">+</span>
             </div>
            <div class="faq-answer">
                <p>
                    Yes, participants can choose to attend the sessions that interest them,
                     depending on the conference registration policy.
                </p>
            </div>

            <div class="faq-question">
                <h3>Will participants receive a certificate?</h3>
                <span class="faq-icon">+</span>
             </div>
            <div class="faq-answer">
                <p>
                     Certificate arrangements will be communicated
                    during the conference.
                </p>
            </div>

        </section>
    </section>
  <script>
                $(document).ready(function() {
                    $('.faq-question').click(function() {
                        let answer = $(this).next('.faq-answer');
                        let icon = $(this).find('.faq-icon');

                          $('.faq-answer').not(answer).stop(true, true).slideUp(300);
                            $('.faq-icon').not(icon).text('+')

                        answer.slideToggle(300);
                    if (icon.text() === "+") {
                        icon.text("-");
                    } else {
                        icon.text("+");
                    }
                    });
                });
    </script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
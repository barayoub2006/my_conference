<?php
$pageTitle = 'Conference Program | AI Security Conference';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/program.css">

    <section id="program_header">
        <h1>Conference Program</h1>
    </section>
    <section id ="program_content">
        <div class="program-schedule">
            
            <section class="program-day" id="day1">
            <span class="day_label">Day 1</span>
            <small class="day_date">december 19 </small>
            <br>
            <div class="session" id ="session1">
            <div class="session-heading">
              <h3 class="title">session 01: Opening Ceremony</h3>
              <span class="room">amphietheater 4</span>
            </div>
            <p class="speaker_name">amireche amir ibrahim</p>
            <small class="time">10:00 AM - 11:00 AM</small>
             <details class="session_details">
                <summary>See more</summary>
                <p>
                 Welcome to the conference! This opening session introduces the event, its main objectives,
                 the program, and the key topics that will be explored over the three days.
                 Participants will get an overview of the conference and an opportunity to understand its goals.
                </p>
            </details>
            </div>

            <div class="session" id="session2">
            <div class="session-heading">
            <h3 class="title">session 02: Vibecoding and AI tools</h3>
             <span class="room">amphietheater 4</span>
             </div>
             <p class="speaker_name">knasse wail yacine</p>
            <small class="time">11:00 AM - 12:00 PM</small>
             <details class="session_details">
                <summary>See more</summary>
                <p>
                Discover how artificial intelligence is changing the way developers write . 
                This session explores AI-powered coding assistants, code generation, debugging tools,
                and how developers can use these technologies to improve productivity and simplify software development.
                </p>
            </details>
            </div>

            <div class="session lunch-break">
            <div class="session-heading">
                <h3 class="title">lunch break</h3>
                <span class ="lunch-icon">🍽️</span>
            </div>
            <small class="time">12:00 PM - 1:00 PM</small>
            </div>

            <div class="session" id="session3">
            <div class="session-heading">
                <h3 class="title">session 03: Workshop AI</h3>
                <span class="room">Lab room 6</span>
            </div>
            <p class="speaker_name">knasse wail yacine</p>
            <small class="time">1:00 PM - 2:30 PM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                In this hands-on workshop, participants will learn how to use AI tools for coding and development.
                The session will cover practical applications of AI in software development, including code generation,
                debugging, and optimization techniques. Attendees will have the opportunity to work on real-world projects
                and gain valuable experience in leveraging AI for their own coding tasks.
                </p>
            </details>
            </div>
            </section>

            <section class="program-day" id="day2">
            <span class="day_label">Day 2</span>
            <small class="day_date">december 20, 2026</small>
            <br>

            <div class="session" id="session4">
            <div class="session-heading">
            <h3 class="title">session 01: Security in Web Development</h3>
            <span class="room">amphietheater 4</span>
            </div>
            <p class="speaker_name">Dr. Ahmed Benali</p>
            <small  class="time">10:00 AM - 11:00 AM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                This session will cover the latest security practices in web development, including common vulnerabilities,
                secure coding techniques, and best practices for protecting web applications from attacks. Participants will
                learn how to identify and mitigate security risks in their own projects.
                </p>
            </details>
            </div>

            <div class="session" id="session5">
            <div class="session-heading">
            <h3 class="title">session 02: Advanced JavaScript Techniques</h3>
            <span class="room">amphietheater 4</span>
            </div>
            <p class="speaker_name">smassel abdeljallil</p>
            <small  class="time">11:00 AM - 12:00 PM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                Explore advanced JavaScript techniques, including asynchronous programming, closures, and design patterns.
                This session will provide developers with the knowledge and skills needed to write efficient and maintainable
                JavaScript code for complex web applications.
                </p>
            </details>
            </div>

            <div class="session lunch-break">
            <div class="session-heading">
            <h3 class="title">lunch break</h3>
            <span class ="lunch-icon">🍽️</span>
            </div>
            <small  class="time">12:00 PM - 1:00 PM</small>
            </div>

            <div class="session" id="session6">
            <div class="session-heading">
            <h3 class="title">session 03: Workshop PHP and SQL</h3>
            <span class="room">Lab room 6</span>
            </div>
            <p class="speaker_name">smassel abdeljallil</p>
            <small  class="time">1:00 PM - 2:30 PM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                This workshop will provide hands-on experience with PHP and SQL, covering essential concepts and best practices for database development.
                Participants will learn how to design and implement efficient database schemas, write optimized queries, and integrate PHP with SQL databases.
                </p>
            </details>
            </div>

            </section>

            <section class="program-day" id="day3">
            <span class="day_label">Day 3</span>
            <small class="day_date">december 21, 2026</small>
            <br>

            <div class="session" id="session7">
            <div class="session-heading">
            <h3 class="title">session 01: Python efficiency in cyber security</h3>
            <span class="room">amphietheater 4</span>
            </div>
            <p class="speaker_name">Benkmache Amine</p>
            <small  class="time">10:00 AM - 11:00 AM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                This session will explore how Python can be used to enhance cybersecurity measures,
                including automated threat detection, incident response, and security analysis.
                this session may be intersting for those who want to expand there security knowledge and,
                 learn how to use Python for practical cybersecurity applications.
                </p>
            </details>
            </div>

            <div class="session" id="session8">
            <div class="session-heading">
            <h3 class="title">session 02:  Python Techniques</h3>
            <span class="room">amphietheater 4</span>
            </div>
            <p class="speaker_name">nafea0_3</p>
            <small  class="time">11:00 AM - 12:00 PM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                This session will cover advanced Python techniques, including data structures, algorithms, and best practices for writing efficient and maintainable code.
                Participants will gain insights into how to leverage Python's capabilities for various applications, from web development to data analysis.
                </p>
            </details>
            </div>

            <div class="session lunch-break" >
            <div class="session-heading">
              <h3>lunch break</h3>
              <span class ="lunch-icon">🍽️</span>
            </div>
            <small  class="time">12:00 PM - 1:00 PM</small>
            </div>

            <div class="session" id="session9">
            <div class="session-heading">
                <h3 class="title">session 03: Workshop Python</h3>
                <span class="room">Lab room 12</span>
            </div>
            <p class="speaker_name">nafea0_3</p>
            <small  class="time">1:00 PM - 2:30 PM</small>
            <details class="session_details">
                <summary>See more</summary>
                <p>
                This workshop will provide hands-on experience with Python, covering essential concepts and best practices for writing efficient and maintainable code.
                Participants will learn how to leverage Python's capabilities for various applications, from web development to data analysis.
                </p>
            </details>
            </div>
            </section>

        </div>
    </section>

    <script src="assets/js/session-store.js"></script>
    <script src="assets/js/org-program.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

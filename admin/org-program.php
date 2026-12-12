<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$pageTitle = 'Sessions Management | AI Security Conference';
$extraAdminCss = '../assets/css/org-program.css';

require_once __DIR__ . '/admin_header.php';
?>

    <div class="container">

        <header class="page-header">

            <div>
                <h1>Sessions Management</h1>
                <p>Manage your conference sessions here.</p>
            </div>

            <a href="dashboard.php" class="back-btn">
                Dashboard
            </a>

        </header>


        <section class="form-section">

            <h2 id="form-title">Add New Session</h2>

            <form id="session-form">

                <div class="form-group">
                    <label for="title">Session Title</label>

                    <input
                        type="text"
                        id="title"
                        placeholder="Enter session title"
                        required>
                </div>


                <div class="form-group">
                    <label for="date">Session Date</label>

                    <input
                        type="date"
                        id="date"
                        required>
                </div>


                <div class="form-row">

                    <div class="form-group">
                        <label for="start-time">Start Time</label>

                        <input
                            type="time"
                            id="start-time"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="end-time">End Time</label>

                        <input
                            type="time"
                            id="end-time"
                            required>
                    </div>

                </div>


                <div class="form-group">
                    <label for="room">Room</label>

                    <input
                        type="text"
                        id="room"
                        placeholder="e.g. Room A, Auditorium"
                        required>
                </div>


                <div class="form-group">
                    <label for="speaker">Speaker</label>

                    <input
                        type="text"
                        id="speaker"
                        placeholder="Enter speaker name"
                        required>
                </div>


                <div class="form-group">
                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        placeholder="Write a short description of the session..."
                        rows="4"></textarea>
                </div>


                <div class="form-buttons">

                    <button type="submit" id="save-btn">
                        Add Session
                    </button>

                    <button type="button" id="cancel-btn">
                        Cancel
                    </button>

                </div>

            </form>

        </section>


        <section class="sessions-section">

            <div class="section-header">

                <div>
                    <h2>Conference Sessions</h2>
                    <p>Manage all scheduled sessions.</p>
                </div>

                <span id="total-count">9 Sessions</span>

            </div>


            <div class="sessions-grid" id="sessions-grid">

                <!-- DAY 1 -->
                <div class="program-day day-group" id="day-1" day_date="2026-12-19">
                    <div class="day-header">
                        <h3 class="day_label">Day 1</h3>
                        <p>December 19, 2026</p>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 01: Opening Ceremony</h3>
                            <p><strong class="speaker_name">amireche amir ibrahim</strong></p>
                            <p class="session-time">10:00 AM - 11:00 AM</p>
                            <p class="room">Amphitheater 4</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 02: Vibecoding and AI Tools</h3>
                            <p><strong class="speaker_name">knasse wail yacine</strong></p>
                            <p class="session-time">11:00 AM - 12:00 PM</p>
                            <p class="session-room">Amphitheater 4</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 03: Workshop AI</h3>
                            <p><strong class="speaker_name">knasse wail yacine</strong></p>
                            <p class="session-time">1:00 PM - 2:30 PM</p>
                            <p class="room">Lab Room 6</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>


                <!-- DAY 2 -->
                <div class="program-day day-group" id="day-2" day_date="2026-12-20">
                    <div class="day-header">
                        <h3>Day 2</h3>
                        <p class="day_date">December 20, 2026</p>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 01: Security in Web Development</h3>
                            <p><strong class="speaker_name">Dr. Ahmed Benali</strong></p>
                            <p class="session-time">10:00 AM - 11:00 AM</p>
                            <p class="room">Amphitheater 4</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 02: Advanced JavaScript Techniques</h3>
                            <p><strong class="speaker_name">smassel abdeljallil</strong></p>
                            <p class="session-time">11:00 AM - 12:00 PM</p>
                            <p class="room">Amphitheater 4</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 03: Workshop PHP and SQL</h3>
                            <p><strong class="speaker_name">smassel abdeljallil</strong></p>
                            <p class="session-time">1:00 PM - 2:30 PM</p>
                            <p class="room">Lab Room 6</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>


                <!-- DAY 3 -->
                <div class="program-day day-group" id="day-3" day_date="2026-12-21">
                    <div class="day-header">
                        <h3 class="day_label">Day 3</h3>
                        <p>December 21, 2026</p>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 01: Python Efficiency in Cyber Security</h3>
                            <p><strong class="speaker_name">Benkmache Amine</strong></p>
                            <p class="session-time">10:00 AM - 11:00 AM</p>
                            <p class="room">Amphitheater 4</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 02: Python Techniques</h3>
                            <p><strong class="speaker_name">nafea0_3</strong></p>
                            <p class="session-time">11:00 AM - 12:00 PM</p>
                            <p class="room">Amphitheater 4</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>

                    <div class="session-card">
                        <div class="session-info">
                            <h3 class="title">Session 03: Workshop Python</h3>
                            <p><strong class="speaker_name">nafea0_3</strong></p>
                            <p class="session-time">1:00 PM - 2:30 PM</p>
                            <p class="room">Lab Room 12</p>
                        </div>
                        <div class="card-buttons">
                            <button type="button" class="edit-btn">Edit</button>
                            <button type="button" class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>

            </div>


        </section>

    </div>

    <script src="../assets/js/session-store.js"></script>
    <script src="../assets/js/org-program.js"></script>
</div>
</body>
</html>

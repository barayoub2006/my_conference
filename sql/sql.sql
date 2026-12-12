CREATE DATABASE IF NOT EXISTS `my_conference`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `my_conference`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `registrations_sessions`;
DROP TABLE IF EXISTS `messages_contact`;
DROP TABLE IF EXISTS `registrations`;
DROP TABLE IF EXISTS `programme`;
DROP TABLE IF EXISTS `speaker_sessions`;
DROP TABLE IF EXISTS `speakers`;
DROP TABLE IF EXISTS `organisateurs`;
DROP TABLE IF EXISTS `conference_info`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `first_name` VARCHAR(150) NOT NULL,
  `last_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'organizer') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `conference_info` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `theme` VARCHAR(120) NOT NULL,
  `dates` VARCHAR(100) NOT NULL,
  `event_start` DATETIME NOT NULL,
  `venue_name` VARCHAR(200) NOT NULL,
  `venue_address` VARCHAR(255) NOT NULL,
  `map_coords` VARCHAR(120) DEFAULT NULL,
  `location` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `context_text` TEXT NOT NULL,
  `objectives_text` TEXT NOT NULL,
  `audience_text` TEXT NOT NULL,
  `topics_text` TEXT NOT NULL,
  `max_capacity` INT UNSIGNED NOT NULL DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `organisateurs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(150) NOT NULL,
  `role` VARCHAR(150) NOT NULL,
  `institution` VARCHAR(200) NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `speakers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(150) NOT NULL,
  `job_title` VARCHAR(150) NOT NULL,
  `bio` TEXT NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `speaker_sessions` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `speaker_id` INT UNSIGNED NOT NULL,
  `session_name` VARCHAR(255) NOT NULL,
  CONSTRAINT `fk_speaker_sessions_speaker`
    FOREIGN KEY (`speaker_id`) REFERENCES `speakers` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `programme` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `day_label` VARCHAR(50) NOT NULL,
  `day_date` VARCHAR(50) NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `speaker_name` VARCHAR(150) DEFAULT NULL,
  `room` VARCHAR(100) DEFAULT NULL,
  `session_details` TEXT DEFAULT NULL,
  `speaker_id` INT UNSIGNED DEFAULT NULL,
  CONSTRAINT `fk_programme_speaker`
    FOREIGN KEY (`speaker_id`) REFERENCES `speakers` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `registrations` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `phone` VARCHAR(30) DEFAULT NULL,
  `organization` VARCHAR(200) DEFAULT NULL,
  `participant_type` ENUM('Student', 'Professional', 'Academic') NOT NULL DEFAULT 'Student',
  `certificate_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('pending', 'confirmed', 'rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `registrations_sessions` (
  `registration_id` INT UNSIGNED NOT NULL,
  `programme_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`registration_id`, `programme_id`),
  CONSTRAINT `fk_reg_sess_registration`
    FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reg_sess_programme`
    FOREIGN KEY (`programme_id`) REFERENCES `programme` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `messages_contact` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('unread', 'read') NOT NULL DEFAULT 'unread',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`first_name`, `last_name`, `phone`, `email`, `password`, `role`) VALUES
('Ayoub', 'Barour', NULL, 'admin@conference.dz', 'DABKK@univ2', 'admin');

INSERT INTO `conference_info`
(`title`, `theme`, `dates`, `event_start`, `venue_name`, `venue_address`, `map_coords`, `location`, `description`, `context_text`, `objectives_text`, `audience_text`, `topics_text`, `max_capacity`)
VALUES
(
  'AI Security Conference',
  'AI x CYBERSECURITY',
  '19–21 December 2026',
  '2026-12-19 09:00:00',
  'University of Constantine 2 (NTIC)',
  'Nouvelle Ville Ali Mendjeli, Constantine, Algeria',
  '36.2458,6.5681',
  'Constantine, Algeria',
  'Securing intelligent systems for a safer digital future. Three days of keynotes, technical tracks, hands-on workshops, and security exchange connecting students, researchers, and practitioners.',
  'Artificial intelligence, large language models, and autonomous agents are rapidly integrating into healthcare, finance, cloud platforms, and critical national infrastructure.',
  'Bridge academic cybersecurity research with hands-on defensive engineering over three intensive days.',
  'Designed for computer science and cybersecurity engineering students, academic researchers, faculty members, and security engineers.',
  'Adversarial machine learning, LLM security, prompt injection, data poisoning detection, privacy-preserving AI, and secure MLOps.',
  100
);

INSERT INTO `organisateurs` (`full_name`, `role`, `institution`, `photo`) VALUES
('Ayoub Barour', 'Organizing Committee · Ing 3 Security', 'University of Constantine 2', 'images/ayoub.png'),
('Anis Mouhamed Djaiz', 'Organizing Committee · Ing 3 Security', 'University of Constantine 2', 'images/anis.png'),
('Ayoub Khellaf', 'Organizing Committee · Ing 3 Security', 'University of Constantine 2', 'images/ayoubk.jpg'),
('Amir Amireche', 'Organizing Committee · Ing 3 Security', 'University of Constantine 2', 'images/amir.png'),
('Mouatez Kouider Imad Eddine', 'Organizing Committee · Ing 3 Security', 'University of Constantine 2', 'images/mouatez.png');

-- 1. amireche amir ibrahim
INSERT INTO `speakers` (`full_name`, `job_title`, `bio`, `photo`) VALUES
('amireche amir ibrahim', 'orgnazire and content creator',
 'helped building this conference site ,a skilled web developer and a passionate content creator  .',
 'images/amir.png');
SET @s1 = LAST_INSERT_ID();
INSERT INTO `speaker_sessions` (`speaker_id`, `session_name`) VALUES
(@s1, 'Opening Ceremony');

-- 2. smassel abdeljallil
INSERT INTO `speakers` (`full_name`, `job_title`, `bio`, `photo`) VALUES
('smassel abdeljallil', 'skilled web developer',
 'a skilled  web devoloper specialist in backend development , with a passion for creating innovative web applications.',
 'images/jalil.png');
SET @s2 = LAST_INSERT_ID();
INSERT INTO `speaker_sessions` (`speaker_id`, `session_name`) VALUES
(@s2, 'Advanced JavaScript Techniques'),
(@s2, 'Workshop PHP and SQL');

-- 3. knasse wail yacine
INSERT INTO `speakers` (`full_name`, `job_title`, `bio`, `photo`) VALUES
('knasse wail yacine', 'uni 2 student',
 'a passionate student interested in web development and artificial intelligence.',
 'images/yacine.png');
SET @s3 = LAST_INSERT_ID();
INSERT INTO `speaker_sessions` (`speaker_id`, `session_name`) VALUES
(@s3, 'Vibecoding and AI tools'),
(@s3, 'Workshop AI');

-- 4. Dr. Ahmed Benali
INSERT INTO `speakers` (`full_name`, `job_title`, `bio`, `photo`) VALUES
('Dr. Ahmed Benali', 'Computer Science Professor',
 'a web developer and researcher with expertise in cybersecurity and software engineering.',
 'images/benali.png');
SET @s4 = LAST_INSERT_ID();
INSERT INTO `speaker_sessions` (`speaker_id`, `session_name`) VALUES
(@s4, 'Security in Web Development');

-- 5. nafea0_3
INSERT INTO `speakers` (`full_name`, `job_title`, `bio`, `photo`) VALUES
('nafea0_3', 'uni 2 student',
 'a passionate student  expert in python programming .',
 'images/nafaa.png');
SET @s5 = LAST_INSERT_ID();
INSERT INTO `speaker_sessions` (`speaker_id`, `session_name`) VALUES
(@s5, 'Workshop Python'),
(@s5, 'Python Techniques');

-- 6. Benkmache Amine
INSERT INTO `speakers` (`full_name`, `job_title`, `bio`, `photo`) VALUES
('Benkmache Amine', 'uni 2 student',
 'a passionate student and expert in cyber security and ethical hacking.',
 'images/amin.jpg');
SET @s6 = LAST_INSERT_ID();
INSERT INTO `speaker_sessions` (`speaker_id`, `session_name`) VALUES
(@s6, 'Python efficiency in cyber security');

INSERT INTO `programme`
(`day_label`, `day_date`, `start_time`, `end_time`, `title`, `speaker_name`, `room`, `session_details`, `speaker_id`)
VALUES
(
  'Day 1',
  '2026-12-19',
  '10:00:00',
  '11:00:00',
  'session 01: Opening Ceremony',
  'amireche amir ibrahim',
  'amphietheater 4',
  'Welcome to the conference! This opening session introduces the event, its main objectives, the program, and the key topics that will be explored over the three days. Participants will get an overview of the conference and an opportunity to understand its goals.',
  @s1
),
(
  'Day 1',
  '2026-12-19',
  '11:00:00',
  '12:00:00',
  'session 02: Vibecoding and AI tools',
  'knasse wail yacine',
  'amphietheater 4',
  'Discover how artificial intelligence is changing the way developers write . This session explores AI-powered coding assistants, code generation, debugging tools, and how developers can use these technologies to improve productivity and simplify software development.',
  @s3
),
(
  'Day 1',
  '2026-12-19',
  '13:00:00',
  '14:30:00',
  'session 03: Workshop AI',
  'knasse wail yacine',
  'Lab room 6',
  'In this hands-on workshop, participants will learn how to use AI tools for coding and development. The session will cover practical applications of AI in software development, including code generation, debugging, and optimization techniques. Attendees will have the opportunity to work on real-world projects and gain valuable experience in leveraging AI for their own coding tasks.',
  @s3
),
(
  'Day 2',
  '2026-12-20',
  '10:00:00',
  '11:00:00',
  'session 01: Security in Web Development',
  'Dr. Ahmed Benali',
  'amphietheater 4',
  'This session will cover the latest security practices in web development, including common vulnerabilities, secure coding techniques, and best practices for protecting web applications from attacks. Participants will learn how to identify and mitigate security risks in their own projects.',
  @s4
),
(
  'Day 2',
  '2026-12-20',
  '11:00:00',
  '12:00:00',
  'session 02: Advanced JavaScript Techniques',
  'smassel abdeljallil',
  'amphietheater 4',
  'Explore advanced JavaScript techniques, including asynchronous programming, closures, and design patterns. This session will provide developers with the knowledge and skills needed to write efficient and maintainable JavaScript code for complex web applications.',
  @s2
),
(
  'Day 2',
  '2026-12-20',
  '13:00:00',
  '14:30:00',
  'session 03: Workshop PHP and SQL',
  'smassel abdeljallil',
  'Lab room 6',
  'This workshop will provide hands-on experience with PHP and SQL, covering essential concepts and best practices for database development. Participants will learn how to design and implement efficient database schemas, write optimized queries, and integrate PHP with SQL databases.',
  @s2
),
(
  'Day 3',
  '2026-12-21',
  '10:00:00',
  '11:00:00',
  'session 01: Python efficiency in cyber security',
  'Benkmache Amine',
  'amphietheater 4',
  'This session will explore how Python can be used to enhance cybersecurity measures, including automated threat detection, incident response, and security analysis. this session may be intersting for those who want to expand there security knowledge and, learn how to use Python for practical cybersecurity applications.',
  @s6
),
(
  'Day 3',
  '2026-12-21',
  '11:00:00',
  '12:00:00',
  'session 02: Python Techniques',
  'nafea0_3',
  'amphietheater 4',
  'This session will cover advanced Python techniques, including data structures, algorithms, and best practices for writing efficient and maintainable code. Participants will gain insights into how to leverage Python\'s capabilities for various applications, from web development to data analysis.',
  @s5
),
(
  'Day 3',
  '2026-12-21',
  '13:00:00',
  '14:30:00',
  'session 03: Workshop Python',
  'nafea0_3',
  'Lab room 12',
  'This workshop will provide hands-on experience with Python, covering essential concepts and best practices for writing efficient and maintainable code. Participants will learn how to leverage Python\'s capabilities for various applications, from web development to data analysis.',
  @s5
);

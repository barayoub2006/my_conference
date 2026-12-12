<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$dataFile = __DIR__ . DIRECTORY_SEPARATOR . 'sessions.json';

$defaults = [
    [
        'id' => 's1',
        'title' => 'Session 01: Opening Ceremony',
        'date' => '2026-12-19',
        'start' => '10:00',
        'end' => '11:00',
        'room' => 'Amphitheater 4',
        'speaker' => 'amireche amir ibrahim',
        'description' => 'Welcome to the conference! This opening session introduces the event, its main objectives, the program, and the key topics that will be explored over the three days. Participants will get an overview of the conference and an opportunity to understand its goals.',
    ],
    [
        'id' => 's2',
        'title' => 'Session 02: Vibecoding and AI Tools',
        'date' => '2026-12-19',
        'start' => '11:00',
        'end' => '12:00',
        'room' => 'Amphitheater 4',
        'speaker' => 'knasse wail yacine',
        'description' => 'Discover how artificial intelligence is changing the way developers write code. This session explores AI-powered coding assistants, code generation, debugging tools, and how developers can use these technologies to improve productivity and simplify software development.',
    ],
    [
        'id' => 's3',
        'title' => 'Session 03: Workshop AI',
        'date' => '2026-12-19',
        'start' => '13:00',
        'end' => '14:30',
        'room' => 'Lab Room 6',
        'speaker' => 'knasse wail yacine',
        'description' => 'In this hands-on workshop, participants will learn how to use AI tools for coding and development. The session will cover practical applications of AI in software development, including code generation, debugging, and optimization techniques.',
    ],
    [
        'id' => 's4',
        'title' => 'Session 01: Security in Web Development',
        'date' => '2026-12-20',
        'start' => '10:00',
        'end' => '11:00',
        'room' => 'Amphitheater 4',
        'speaker' => 'Dr. Ahmed Benali',
        'description' => 'This session will cover the latest security practices in web development, including common vulnerabilities, secure coding techniques, and best practices for protecting web applications from attacks.',
    ],
    [
        'id' => 's5',
        'title' => 'Session 02: Advanced JavaScript Techniques',
        'date' => '2026-12-20',
        'start' => '11:00',
        'end' => '12:00',
        'room' => 'Amphitheater 4',
        'speaker' => 'smassel abdeljallil',
        'description' => 'Explore advanced JavaScript techniques, including asynchronous programming, closures, and design patterns. This session will provide developers with the knowledge and skills needed to write efficient and maintainable JavaScript code for complex web applications.',
    ],
    [
        'id' => 's6',
        'title' => 'Session 03: Workshop PHP and SQL',
        'date' => '2026-12-20',
        'start' => '13:00',
        'end' => '14:30',
        'room' => 'Lab Room 6',
        'speaker' => 'smassel abdeljallil',
        'description' => 'This workshop will provide hands-on experience with PHP and SQL, covering essential concepts and best practices for database development. Participants will learn how to design efficient database schemas, write optimized queries, and integrate PHP with SQL databases.',
    ],
    [
        'id' => 's7',
        'title' => 'Session 01: Python Efficiency in Cyber Security',
        'date' => '2026-12-21',
        'start' => '10:00',
        'end' => '11:00',
        'room' => 'Amphitheater 4',
        'speaker' => 'Benkmache Amine',
        'description' => 'This session will explore how Python can be used to enhance cybersecurity measures, including automated threat detection, incident response, and security analysis.',
    ],
    [
        'id' => 's8',
        'title' => 'Session 02: Python Techniques',
        'date' => '2026-12-21',
        'start' => '11:00',
        'end' => '12:00',
        'room' => 'Amphitheater 4',
        'speaker' => 'nafea0_3',
        'description' => 'This session will cover advanced Python techniques, including data structures, algorithms, and best practices for writing efficient and maintainable code.',
    ],
    [
        'id' => 's9',
        'title' => 'Session 03: Workshop Python',
        'date' => '2026-12-21',
        'start' => '13:00',
        'end' => '14:30',
        'room' => 'Lab Room 12',
        'speaker' => 'nafea0_3',
        'description' => 'This workshop will provide hands-on experience with Python, covering essential concepts and best practices for writing efficient and maintainable code.',
    ],
];

function sanitizeSessions(array $items): array
{
    $clean = [];
    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }
        $clean[] = [
            'id' => (string)($item['id'] ?? ('s' . uniqid())),
            'title' => (string)($item['title'] ?? ''),
            'date' => (string)($item['date'] ?? ''),
            'start' => (string)($item['start'] ?? ''),
            'end' => (string)($item['end'] ?? ''),
            'room' => (string)($item['room'] ?? ''),
            'speaker' => (string)($item['speaker'] ?? ''),
            'description' => (string)($item['description'] ?? ''),
        ];
    }
    return $clean;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw ?: '', true);

    if (is_array($decoded) && array_key_exists('sessions', $decoded) && is_array($decoded['sessions'])) {
        $sessions = sanitizeSessions($decoded['sessions']);
    } elseif (is_array($decoded) && ($decoded === [] || array_keys($decoded) === range(0, count($decoded) - 1))) {
        $sessions = sanitizeSessions($decoded);
    } else {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload.']);
        exit;
    }

    $encoded = json_encode($sessions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($encoded === false || file_put_contents($dataFile, $encoded, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save sessions file.']);
        exit;
    }

    echo json_encode(['ok' => true, 'sessions' => $sessions]);
    exit;
}

if (is_file($dataFile)) {
    $raw = file_get_contents($dataFile);
    $decoded = json_decode($raw ?: '', true);
    if (is_array($decoded)) {
        echo json_encode(['initialized' => true, 'sessions' => sanitizeSessions($decoded)]);
        exit;
    }
}

echo json_encode(['initialized' => false, 'sessions' => $defaults]);

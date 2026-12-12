<?php
$pageTitle = 'AI Security Conference | Home';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';


$confInfo = [
    'title' => 'AI Security Conference',
    'theme' => 'AI x CYBERSECURITY',
    'dates' => '19–21 December 2026',
    'event_start' => '2026-12-19T09:00:00',
    'venue_name' => 'University Conference Center',
    'location' => 'Constantine, Algeria',
    'description' => 'Securing intelligent systems for a safer digital future. Three days of keynotes, technical tracks, hands-on workshops, and security exchange connecting students, researchers, and practitioners.',
    'context_text' => 'Artificial intelligence, large language models, and autonomous agents are rapidly integrating into healthcare, finance, cloud platforms, and critical national infrastructure. While these systems unlock major capabilities, they also expand the cyber attack surface across training pipelines, model weights, APIs, and decision workflows. AI Security Conference addresses the urgent need to understand, test, and harden intelligent systems against emerging adversarial threats.',
    'objectives_text' => 'Bridge academic cybersecurity research with hands-on defensive engineering over three intensive days. Participants will learn systematic threat modeling for AI systems, evaluate model robustness against evasion and poisoning attacks, design reliable guardrails for generative models, and exchange reproducible security methodologies across universities and industry teams.',
    'audience_text' => 'Designed for computer science and cybersecurity engineering students, academic researchers, faculty members, SOC and application security analysts, machine learning engineers, and technology leaders seeking actionable practices in AI defense and trustworthy deployment.',
    'topics_text' => 'Adversarial machine learning and robustness verification; LLM security, prompt injection, and autonomous agent guardrails; training data poisoning and backdoor detection; privacy-preserving AI (federated learning and differential privacy); red-teaming frameworks, model auditing, and secure MLOps pipelines.',
    'max_capacity' => 100
];

$seatsRemaining = 100;
$maxCapacity = 100;

$organizers = [
    [
        'name' => 'Ayoub Barour',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => 'images/ayoub.png'
    ],
    [
        'name' => 'Anis Mouhamed Djaiz',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => 'images/anis.png'
    ],
    [
        'name' => 'Ayoub Khellaf',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => 'images/ayoubk.jpg'
    ],
    [
        'name' => 'Amir Amireche',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => 'images/amir.png'
    ],
    [
        'name' => 'Mouatez Kouider Imad Eddine',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => 'images/mouatez.png'
    ]
];

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmtInfo = $pdo->query("SELECT * FROM conference_info ORDER BY id ASC LIMIT 1");
        $rowInfo = $stmtInfo ? $stmtInfo->fetch(PDO::FETCH_ASSOC) : false;
        if ($rowInfo) {
            $confInfo = array_merge($confInfo, array_filter($rowInfo, static fn($v) => $v !== null && $v !== ''));
        }

        $rawDateSource = $rowInfo['event_start']
            ?? $rowInfo['start_datetime']
            ?? $rowInfo['start_date']
            ?? $confInfo['event_start']
            ?? '2026-12-19T09:00:00';

        $normalizedDate = trim((string) $rawDateSource);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $normalizedDate)) {
            $normalizedDate .= 'T09:00:00';
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}(:\d{2})?$/', $normalizedDate)) {
            $normalizedDate = str_replace(' ', 'T', $normalizedDate);
        }

        $parsedTs = strtotime($normalizedDate);
        if ($parsedTs !== false) {
            $confInfo['event_start'] = date('Y-m-d\TH:i:s', $parsedTs);
        } else {
            $confInfo['event_start'] = '2026-12-19T09:00:00';
        }

        $maxCapacity = max(1, (int) ($confInfo['max_capacity'] ?? 100));

        if (function_exists('getRemainingPlaces')) {
            $seatsRemaining = getRemainingPlaces($pdo);
        } else {
            $stmtSeats = $pdo->query("
                SELECT
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN LOWER(status) = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_count
                FROM `registrations`
            ");
            $seatRow = $stmtSeats ? $stmtSeats->fetch(PDO::FETCH_ASSOC) : false;
            if ($seatRow && ((int) ($seatRow['total_count'] ?? 0) > 0 || (int) ($seatRow['confirmed_count'] ?? 0) > 0)) {
                $confirmedCount = (int) ($seatRow['confirmed_count'] ?? 0);
                $seatsRemaining = max(0, $maxCapacity - $confirmedCount);
            } else {
                $seatsRemaining = min($maxCapacity, 80);
            }
        }

        $stmtOrg = $pdo->query("SELECT * FROM organisateurs ORDER BY id ASC");
        $rowsOrg = $stmtOrg ? $stmtOrg->fetchAll(PDO::FETCH_ASSOC) : [];
        if (!empty($rowsOrg)) {
            $organizers = $rowsOrg;
        }
    } catch (Throwable $e) {
        // Fallback defaults remain active if tables are empty or not yet initialized
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <section class="hero-section hero-with-video">
    <video class="hero-bg-video" autoplay muted loop playsinline preload="metadata">
      <source src="vedio/vedio.mp4" type="video/mp4">
    </video>
    <div class="hero-video-overlay" aria-hidden="true"></div>

    <div class="page-wrap hero-stack">
      <span class="hero-badge"><?php echo function_exists('e') ? e($confInfo['theme']) : htmlspecialchars($confInfo['theme'], ENT_QUOTES, 'UTF-8'); ?></span>
      <h1 class="hero-heading"><?php echo function_exists('e') ? e($confInfo['title']) : htmlspecialchars($confInfo['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="hero-text"><?php echo function_exists('e') ? e($confInfo['description']) : htmlspecialchars($confInfo['description'], ENT_QUOTES, 'UTF-8'); ?></p>

      <div class="hero-buttons">
        <a href="register.php" class="btn-primary">Register Now &rarr;</a>
        <a href="program.php" class="btn-secondary">Explore Program</a>
      </div>

      <div class="hero-meta-line">
        <span><?php echo function_exists('e') ? e($confInfo['dates']) : htmlspecialchars($confInfo['dates'], ENT_QUOTES, 'UTF-8'); ?></span>
        <span class="hero-meta-sep">|</span>
        <span><?php echo function_exists('e') ? e($confInfo['venue_name']) : htmlspecialchars($confInfo['venue_name'], ENT_QUOTES, 'UTF-8'); ?></span>
        <span class="hero-meta-sep">|</span>
        <span><?php echo function_exists('e') ? e($confInfo['location']) : htmlspecialchars($confInfo['location'], ENT_QUOTES, 'UTF-8'); ?></span>
      </div>

      <div class="hero-timer-bar">
        <div id="eventTimer" class="countdown-box" data-target="<?php echo function_exists('e') ? e($confInfo['event_start']) : htmlspecialchars($confInfo['event_start'], ENT_QUOTES, 'UTF-8'); ?>">
          <span class="countdown-title">Starts In</span>
          <div class="countdown-grid">
            <div class="time-cell">
              <span id="daysCount" class="time-num">00</span>
              <span class="time-unit">Days</span>
            </div>
            <div class="time-cell">
              <span id="hoursCount" class="time-num">00</span>
              <span class="time-unit">Hours</span>
            </div>
            <div class="time-cell">
              <span id="minsCount" class="time-num">00</span>
              <span class="time-unit">Min</span>
            </div>
            <div class="time-cell">
              <span id="secsCount" class="time-num">00</span>
              <span class="time-unit">Sec</span>
            </div>
          </div>
        </div>

        <div class="hero-seats-box">
          <div class="hero-seats-num"><?php echo (int) $seatsRemaining; ?> <span>/ <?php echo (int) $maxCapacity; ?></span></div>
          <div class="hero-seats-label">Seats Remaining</div>
        </div>
      </div>
    </div>
  </section>

  <section class="content-section">
    <div class="page-wrap">
      <div class="section-header">
        <span class="section-tag">Detailed Presentation</span>
        <h2 class="section-heading">Conference Overview</h2>
        <p class="section-lead">
          Context, scientific and educational objectives, target audience, and key technical topics covered during the three-day event.
        </p>
      </div>

      <div class="overview-grid">
        <article class="info-card">
          <h3 class="card-title">Context</h3>
          <p class="card-text"><?php echo function_exists('e') ? e($confInfo['context_text']) : htmlspecialchars($confInfo['context_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>

        <article class="info-card">
          <h3 class="card-title">Scientific &amp; Educational Objectives</h3>
          <p class="card-text"><?php echo function_exists('e') ? e($confInfo['objectives_text']) : htmlspecialchars($confInfo['objectives_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>

        <article class="info-card">
          <h3 class="card-title">Target Audience</h3>
          <p class="card-text"><?php echo function_exists('e') ? e($confInfo['audience_text']) : htmlspecialchars($confInfo['audience_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>

        <article class="info-card">
          <h3 class="card-title">Topics Covered</h3>
          <p class="card-text"><?php echo function_exists('e') ? e($confInfo['topics_text']) : htmlspecialchars($confInfo['topics_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
      </div>
    </div>
  </section>

  <section class="content-section section-alt">
    <div class="page-wrap">
      <div class="section-header">
        <span class="section-tag">Organizing Committee</span>
        <h2 class="section-heading">Organizing Team</h2>
        <p class="section-lead">
          Computer security engineering students from University of Constantine 2 coordinating the conference.
        </p>
      </div>

      <div class="team-grid">
        <?php foreach ($organizers as $member): ?>
          <?php
            $fullName = $member['name'] ?? ($member['full_name'] ?? 'Organizer');
            $role = $member['role'] ?? 'Organizing Committee · Ing 3 Security';
            $org = $member['institution'] ?? ($member['organization'] ?? 'University of Constantine 2');
            $photo = $member['photo'] ?? '';
            $parts = preg_split('/\s+/', trim($fullName));
            $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'C'), 0, 1));
          ?>
          <article class="member-card">
            <?php $resolvedPhoto = function_exists('resolveImagePath') ? resolveImagePath($photo) : $photo; ?>
            <?php if (!empty($resolvedPhoto)): ?>
              <img src="<?php echo function_exists('e') ? e($resolvedPhoto) : htmlspecialchars($resolvedPhoto, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo function_exists('e') ? e($fullName) : htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>" class="member-avatar">
            <?php else: ?>
              <div class="member-avatar"><?php echo function_exists('e') ? e($initials) : htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <div>
              <h3 class="member-name"><?php echo function_exists('e') ? e($fullName) : htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="member-role"><?php echo function_exists('e') ? e($role) : htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?></p>
              <p class="member-org"><?php echo function_exists('e') ? e($org) : htmlspecialchars($org, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
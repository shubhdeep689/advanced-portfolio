<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'portfolio database';

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

function ensureSkillLevelColumn($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $check = $conn->query("SHOW COLUMNS FROM skills LIKE 'level'");
    if ($check && $check->num_rows === 0) {
        $conn->query("ALTER TABLE skills ADD COLUMN level INT NOT NULL DEFAULT 85 AFTER description");
    }
}

function ensureTimelineFeaturedColumns($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    foreach (['education', 'experience'] as $table) {
        $check = $conn->query("SHOW COLUMNS FROM `{$table}` LIKE 'is_featured'");
        if ($check && $check->num_rows === 0) {
            $conn->query("ALTER TABLE `{$table}` ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0 AFTER display_order");
        }
    }
}

function ensureHeroSettingsTable($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $conn->query("
        CREATE TABLE IF NOT EXISTS hero_settings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            greeting_text VARCHAR(120) NOT NULL DEFAULT 'Hi, I\'m',
            name_text VARCHAR(120) NOT NULL DEFAULT 'Shubhdeep',
            headline_prefix VARCHAR(160) NOT NULL DEFAULT 'Crafting Robust',
            navbar_tagline VARCHAR(120) NOT NULL DEFAULT 'Python & Django',
            typewriter_words TEXT NOT NULL,
            homepage_tags TEXT NOT NULL,
            description TEXT NOT NULL,
            availability_text VARCHAR(200) NOT NULL DEFAULT 'Available for freelance & full-time roles',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $columns = $conn->query("SHOW COLUMNS FROM hero_settings");
    if ($columns) {
        $exists = [];
        while ($column = $columns->fetch_assoc()) {
            $exists[] = $column['Field'];
        }

        if (!in_array('navbar_tagline', $exists, true)) {
            $conn->query("ALTER TABLE hero_settings ADD COLUMN navbar_tagline VARCHAR(120) NOT NULL DEFAULT 'Python & Django' AFTER headline_prefix");
        }

        if (!in_array('homepage_tags', $exists, true)) {
            $conn->query("ALTER TABLE hero_settings ADD COLUMN homepage_tags TEXT NOT NULL AFTER typewriter_words");
        }
    }

    $rowCheck = $conn->query("SELECT COUNT(*) AS total FROM hero_settings");
    if ($rowCheck) {
        $row = $rowCheck->fetch_assoc();
        if ((int) $row['total'] === 0) {
            $defaultGreeting = "Hi, I'm";
            $defaultName = 'Shubhdeep';
            $defaultHeadline = 'Crafting Robust';
            $defaultTagline = 'Python & Django';
            $defaultWords = "Python & Django\nDjango REST Framework\nREST API\nBackend Systems";
            $defaultTags = "Python\nDjango\nMySQL\nREST API";
            $defaultDescription = "Building practical, high-performance web applications with clean Django MVT architecture, secure REST APIs, and responsive modern frontend experiences.";
            $defaultAvailability = 'Available for freelance & full-time roles';

            $stmt = $conn->prepare("INSERT INTO hero_settings (greeting_text, name_text, headline_prefix, navbar_tagline, typewriter_words, homepage_tags, description, availability_text) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "ssssssss",
                $defaultGreeting,
                $defaultName,
                $defaultHeadline,
                $defaultTagline,
                $defaultWords,
                $defaultTags,
                $defaultDescription,
                $defaultAvailability
            );
            $stmt->execute();
            $stmt->close();
        }
    }
}

function getHeroSettings($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return [
            'greeting_text' => "Hi, I'm",
            'name_text' => 'Shubhdeep',
            'headline_prefix' => 'Crafting Robust',
            'navbar_tagline' => 'Python & Django',
            'typewriter_words' => ['Python & Django', 'Django REST Framework', 'REST API', 'Backend Systems'],
            'homepage_tags' => "Python\nDjango\nMySQL\nREST API",
            'description' => 'Building practical, high-performance web applications with clean Django MVT architecture, secure REST APIs, and responsive modern frontend experiences.',
            'availability_text' => 'Available for freelance & full-time roles'
        ];
    }

    ensureHeroSettingsTable($conn);

    $result = $conn->query("SELECT * FROM hero_settings ORDER BY id DESC LIMIT 1");
    if (!$result || $result->num_rows === 0) {
        return [
            'greeting_text' => "Hi, I'm",
            'name_text' => 'Shubhdeep',
            'headline_prefix' => 'Crafting Robust',
            'navbar_tagline' => 'Python & Django',
            'typewriter_words' => ['Python & Django', 'Django REST Framework', 'REST API', 'Backend Systems'],
            'homepage_tags' => "Python\nDjango\nMySQL\nREST API",
            'description' => 'Building practical, high-performance web applications with clean Django MVT architecture, secure REST APIs, and responsive modern frontend experiences.',
            'availability_text' => 'Available for freelance & full-time roles'
        ];
    }

    $row = $result->fetch_assoc();
    $words = [];
    foreach (preg_split('/\r\n|\n|,/', (string) ($row['typewriter_words'] ?? '')) as $word) {
        $clean = trim((string) $word);
        if ($clean !== '') {
            $words[] = $clean;
        }
    }

    if (empty($words)) {
        $words = ['Python & Django', 'Django REST Framework', 'REST API', 'Backend Systems'];
    }

    return [
        'greeting_text' => trim((string) ($row['greeting_text'] ?? "Hi, I'm")),
        'name_text' => trim((string) ($row['name_text'] ?? 'Shubhdeep')),
        'headline_prefix' => trim((string) ($row['headline_prefix'] ?? 'Crafting Robust')),
        'navbar_tagline' => trim((string) ($row['navbar_tagline'] ?? 'Python & Django')),
        'typewriter_words' => $words,
        'homepage_tags' => trim((string) ($row['homepage_tags'] ?? "Python\nDjango\nMySQL\nREST API")),
        'description' => trim((string) ($row['description'] ?? 'Building practical, high-performance web applications with clean Django MVT architecture, secure REST APIs, and responsive modern frontend experiences.')),
        'availability_text' => trim((string) ($row['availability_text'] ?? 'Available for freelance & full-time roles'))
    ];
}

function ensureResumeSettingsTable($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $conn->query(
        "CREATE TABLE IF NOT EXISTS resume_settings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            resume_file VARCHAR(255) NOT NULL DEFAULT '',
            resume_url VARCHAR(255) NOT NULL DEFAULT '',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $rowCheck = $conn->query("SELECT COUNT(*) AS total FROM resume_settings");
    if ($rowCheck) {
        $row = $rowCheck->fetch_assoc();
        if ((int) $row['total'] === 0) {
            $defaultFile = '';
            $defaultUrl = '';
            $stmt = $conn->prepare("INSERT INTO resume_settings (resume_file, resume_url) VALUES (?, ?)");
            $stmt->bind_param("ss", $defaultFile, $defaultUrl);
            $stmt->execute();
            $stmt->close();
        }
    }
}

function getResumeSettings($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return [
            'resume_file' => '',
            'resume_url' => ''
        ];
    }

    ensureResumeSettingsTable($conn);

    $result = $conn->query("SELECT * FROM resume_settings ORDER BY id DESC LIMIT 1");
    if (!$result || $result->num_rows === 0) {
        return [
            'resume_file' => '',
            'resume_url' => ''
        ];
    }

    $row = $result->fetch_assoc();
    return [
        'resume_file' => trim((string) ($row['resume_file'] ?? '')),
        'resume_url' => trim((string) ($row['resume_url'] ?? ''))
    ];
}

function getResumePublicUrl($conn) {
    $settings = getResumeSettings($conn);
    $resumeFile = trim((string) ($settings['resume_file'] ?? ''));
    $resumeUrl = trim((string) ($settings['resume_url'] ?? ''));

    if ($resumeFile !== '') {
        return '/portfolio/uploads/' . ltrim($resumeFile, '/');
    }

    if ($resumeUrl !== '') {
        return $resumeUrl;
    }

    return '#';
}

function ensureFooterSettingsTable($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $conn->query(
        "CREATE TABLE IF NOT EXISTS footer_settings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            brand_name VARCHAR(120) NOT NULL DEFAULT 'Shubhdeep',
            brand_tagline VARCHAR(120) NOT NULL DEFAULT 'Python & Django Developer',
            copyright_text TEXT NOT NULL,
            quick_links TEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $rowCheck = $conn->query("SELECT COUNT(*) AS total FROM footer_settings");
    if ($rowCheck) {
        $row = $rowCheck->fetch_assoc();
        if ((int) $row['total'] === 0) {
            $brandName = 'Shubhdeep';
            $brandTagline = 'Python & Django Developer';
            $copyrightText = 'Crafted with ♥ by Shubhdeep • Python & Django Developer';
            $quickLinks = "Back to Top|/portfolio/index.php#hero\nProjects|/portfolio/projects.php\nSkills|/portfolio/index.php#skills\nContact|/portfolio/contact.php";

            $stmt = $conn->prepare("INSERT INTO footer_settings (brand_name, brand_tagline, copyright_text, quick_links) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $brandName, $brandTagline, $copyrightText, $quickLinks);
            $stmt->execute();
            $stmt->close();
        }
    }
}

function getFooterSettings($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return [
            'brand_name' => 'Shubhdeep',
            'brand_tagline' => 'Python & Django Developer',
            'copyright_text' => 'Crafted with ♥ by Shubhdeep • Python & Django Developer',
            'quick_links' => "Back to Top|/portfolio/index.php#hero\nProjects|/portfolio/projects.php\nSkills|/portfolio/index.php#skills\nContact|/portfolio/contact.php"
        ];
    }

    ensureFooterSettingsTable($conn);

    $result = $conn->query("SELECT * FROM footer_settings ORDER BY id DESC LIMIT 1");
    if (!$result || $result->num_rows === 0) {
        return [
            'brand_name' => 'Shubhdeep',
            'brand_tagline' => 'Python & Django Developer',
            'copyright_text' => 'Crafted with ♥ by Shubhdeep • Python & Django Developer',
            'quick_links' => "Back to Top|/portfolio/index.php#hero\nProjects|/portfolio/projects.php\nSkills|/portfolio/index.php#skills\nContact|/portfolio/contact.php"
        ];
    }

    $row = $result->fetch_assoc();
    return [
        'brand_name' => trim((string) ($row['brand_name'] ?? 'Shubhdeep')),
        'brand_tagline' => trim((string) ($row['brand_tagline'] ?? 'Python & Django Developer')),
        'copyright_text' => trim((string) ($row['copyright_text'] ?? 'Crafted with ♥ by Shubhdeep • Python & Django Developer')),
        'quick_links' => trim((string) ($row['quick_links'] ?? "Back to Top|/portfolio/index.php#hero\nProjects|/portfolio/projects.php\nSkills|/portfolio/index.php#skills\nContact|/portfolio/contact.php"))
    ];
}

function getFooterQuickLinks($conn) {
    $settings = getFooterSettings($conn);
    $raw = $settings['quick_links'] ?? "";
    $items = [];

    foreach (preg_split('/\r\n|\n/', $raw) as $line) {
        $parts = array_map('trim', explode('|', (string) $line, 2));
        $label = $parts[0] ?? '';
        $url = $parts[1] ?? '';

        if ($label === '' || $url === '') {
            continue;
        }

        $items[] = ['label' => $label, 'url' => $url];
    }

    if ($items === []) {
        $items = [
            ['label' => 'Back to Top', 'url' => '/portfolio/index.php#hero'],
            ['label' => 'Projects', 'url' => '/portfolio/projects.php'],
            ['label' => 'Skills', 'url' => '/portfolio/index.php#skills'],
            ['label' => 'Contact', 'url' => '/portfolio/contact.php']
        ];
    }

    return $items;
}

function ensureOfferingsTable($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $conn->query(
        "CREATE TABLE IF NOT EXISTS offerings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            category VARCHAR(120) NOT NULL DEFAULT '',
            description TEXT NOT NULL,
            icon VARCHAR(80) NOT NULL DEFAULT '',
            display_order INT NOT NULL DEFAULT 0,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $columnsResult = $conn->query("SHOW COLUMNS FROM offerings");
    $existingColumns = [];
    if ($columnsResult) {
        while ($column = $columnsResult->fetch_assoc()) {
            $existingColumns[] = $column['Field'];
        }
    }

    $columnDefinitions = [
        'category' => "ALTER TABLE offerings ADD COLUMN category VARCHAR(120) NOT NULL DEFAULT '' AFTER title",
        'description' => "ALTER TABLE offerings ADD COLUMN description TEXT NOT NULL AFTER category",
        'icon' => "ALTER TABLE offerings ADD COLUMN icon VARCHAR(255) NOT NULL DEFAULT '' AFTER description",
        'display_order' => "ALTER TABLE offerings ADD COLUMN display_order INT NOT NULL DEFAULT 0 AFTER icon",
        'is_active' => "ALTER TABLE offerings ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER display_order",
    ];

    foreach ($columnDefinitions as $column => $alterSql) {
        if (!in_array($column, $existingColumns, true)) {
            $conn->query($alterSql);
        }
    }

    $iconField = $conn->query("SHOW COLUMNS FROM offerings LIKE 'icon'");
    if ($iconField && $iconField->num_rows > 0) {
        $iconColumn = $iconField->fetch_assoc();
        if (($iconColumn['Type'] ?? '') !== 'varchar(255)' && stripos((string) ($iconColumn['Type'] ?? ''), 'varchar(255)') === false) {
            $conn->query("ALTER TABLE offerings MODIFY COLUMN icon VARCHAR(255) NOT NULL DEFAULT ''");
        }
    }

    $countResult = $conn->query("SELECT COUNT(*) AS total FROM offerings");
    if ($countResult) {
        $total = (int) $countResult->fetch_assoc()['total'];

        if ($total === 0) {
            $defaults = [
                ['AI Apps', 'AI Solutions', 'AI-powered features and applications designed to make websites and business workflows smarter and more useful.', 'brain-circuit', 1],
                ['Websites & Web Apps', 'Web Development', 'Modern responsive websites and full web applications with clean interfaces, backend functionality and databases.', 'monitor-smartphone', 2],
                ['Academic & Project Support', 'Mentorship', 'Guidance for academic projects, prototyping, and practical implementation for learning and portfolio building.', 'graduation-cap', 3],
            ];

            foreach ($defaults as $offering) {
                $title = $offering[0];
                $category = $offering[1];
                $description = $offering[2];
                $icon = $offering[3];
                $displayOrder = (int) $offering[4];

                $stmt = $conn->prepare("INSERT INTO offerings (title, category, description, icon, display_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                if (!$stmt) {
                    continue;
                }

                $stmt->bind_param("ssssi", $title, $category, $description, $icon, $displayOrder);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
}

function getOfferings($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return [];
    }

    ensureOfferingsTable($conn);

    $result = $conn->query("SELECT * FROM offerings WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
    if (!$result) {
        return [];
    }

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => (int) ($row['id'] ?? 0),
            'title' => trim((string) ($row['title'] ?? '')),
            'category' => trim((string) ($row['category'] ?? '')),
            'description' => trim((string) ($row['description'] ?? '')),
            'icon' => trim((string) ($row['icon'] ?? '')),
            'display_order' => (int) ($row['display_order'] ?? 0),
            'is_active' => (int) ($row['is_active'] ?? 1),
        ];
    }

    return $items;
}

function ensureHabitTrackerTable($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $conn->query("
        CREATE TABLE IF NOT EXISTS habit_tracker_sessions (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            session_date DATE NOT NULL UNIQUE,
            session_count INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function normalizeHabitTrackerDate($date) {
    $value = trim((string) $date);
    if ($value === '') {
        return null;
    }

    $ts = strtotime($value);
    if ($ts === false) {
        return null;
    }

    return date('Y-m-d', $ts);
}

function getHabitTrackerSessionMap($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return [];
    }

    ensureHabitTrackerTable($conn);

    $result = $conn->query("SELECT session_date, session_count FROM habit_tracker_sessions ORDER BY session_date ASC");
    if (!$result) {
        return [];
    }

    $map = [];
    while ($row = $result->fetch_assoc()) {
        $date = normalizeHabitTrackerDate($row['session_date'] ?? '');
        if ($date === null) {
            continue;
        }

        $map[$date] = (int) ($row['session_count'] ?? 0);
    }

    return $map;
}

function updateHabitTrackerSession($conn, $date, $direction = 1) {
    if (!$conn || !$conn instanceof mysqli) {
        return [
            'success' => false,
            'message' => 'Database connection is unavailable.',
            'count' => 0,
        ];
    }

    $normalized = normalizeHabitTrackerDate($date);
    if ($normalized === null) {
        return [
            'success' => false,
            'message' => 'Invalid date value.',
            'count' => 0,
        ];
    }

    ensureHabitTrackerTable($conn);

    $currentResult = $conn->prepare("SELECT session_count FROM habit_tracker_sessions WHERE session_date = ? LIMIT 1");
    $currentResult->bind_param("s", $normalized);
    $currentResult->execute();
    $currentValue = $currentResult->get_result()->fetch_assoc();
    $currentResult->close();

    $currentCount = (int) ($currentValue['session_count'] ?? 0);
    $newCount = $currentCount + (int) $direction;

    if ($newCount <= 0) {
        $deleteStmt = $conn->prepare("DELETE FROM habit_tracker_sessions WHERE session_date = ?");
        $deleteStmt->bind_param("s", $normalized);
        $deleteStmt->execute();
        $deleteStmt->close();

        return [
            'success' => true,
            'date' => $normalized,
            'count' => 0,
        ];
    }

    if ($currentCount > 0) {
        $updateStmt = $conn->prepare("UPDATE habit_tracker_sessions SET session_count = ? WHERE session_date = ?");
        $updateStmt->bind_param("is", $newCount, $normalized);
        $updateStmt->execute();
        $updateStmt->close();
    } else {
        $insertStmt = $conn->prepare("INSERT INTO habit_tracker_sessions (session_date, session_count) VALUES (?, ?)");
        $insertStmt->bind_param("si", $normalized, $newCount);
        $insertStmt->execute();
        $insertStmt->close();
    }

    return [
        'success' => true,
        'date' => $normalized,
        'count' => $newCount,
    ];
}

function resetHabitTrackerData($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return false;
    }

    ensureHabitTrackerTable($conn);
    $conn->query("DELETE FROM habit_tracker_sessions");
    return true;
}

function getHabitTrackerSummary($conn) {
    $sessions = getHabitTrackerSessionMap($conn);
    $dates = array_keys($sessions);
    sort($dates, SORT_STRING);

    $totalSessions = array_sum($sessions);
    $longestStreak = 0;
    $currentStreak = 0;

    if ($dates !== []) {
        $today = new DateTimeImmutable('today');
        $firstDate = new DateTimeImmutable($dates[0]);
        $lastDate = new DateTimeImmutable($dates[count($dates) - 1]);

        $runStart = $firstDate;
        $runLength = 0;
        $cursor = $firstDate;

        while ($cursor <= $today) {
            $dateKey = $cursor->format('Y-m-d');
            if (isset($sessions[$dateKey])) {
                $runLength = 0;
            } else {
                $runLength++;
                if ($runLength > $longestStreak) {
                    $longestStreak = $runLength;
                }
            }
            $cursor = $cursor->modify('+1 day');
        }

        $currentStreak = 0;
        $cursor = $today;
        while ($cursor >= $lastDate) {
            $dateKey = $cursor->format('Y-m-d');
            if (isset($sessions[$dateKey])) {
                break;
            }
            $currentStreak++;
            $cursor = $cursor->modify('-1 day');
        }

        if (isset($sessions[$today->format('Y-m-d')])) {
            $currentStreak = 0;
        }
    }

    $now = new DateTimeImmutable('now');
    $startOfWeek = (clone $now)->modify('last sunday')->setTime(0, 0, 0);
    $startOfMonth = new DateTimeImmutable($now->format('Y-m-01 00:00:00'));

    $weeklyCount = 0;
    $monthlyCount = 0;

    foreach ($sessions as $dateKey => $count) {
        $dateObj = new DateTimeImmutable($dateKey);
        if ($dateObj >= $startOfWeek) {
            $weeklyCount += $count;
        }
        if ($dateObj >= $startOfMonth) {
            $monthlyCount += $count;
        }
    }

    return [
        'total_sessions' => $totalSessions,
        'longest_streak' => $longestStreak,
        'current_streak' => $currentStreak,
        'weekly_count' => $weeklyCount,
        'monthly_count' => $monthlyCount,
    ];
}

function ensureSocialLinksTable($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return;
    }

    $conn->query("
        CREATE TABLE IF NOT EXISTS social_links (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            platform VARCHAR(50) NOT NULL,
            label VARCHAR(80) NOT NULL,
            url TEXT NOT NULL,
            icon VARCHAR(255) NOT NULL,
            is_visible TINYINT(1) NOT NULL DEFAULT 1,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $iconField = $conn->query("SHOW COLUMNS FROM social_links LIKE 'icon'");
    if ($iconField && $iconField->num_rows > 0) {
        $iconColumn = $iconField->fetch_assoc();
        if (($iconColumn['Type'] ?? '') !== 'varchar(255)' && stripos((string) ($iconColumn['Type'] ?? ''), 'varchar(255)') === false) {
            $conn->query("ALTER TABLE social_links MODIFY COLUMN icon VARCHAR(255) NOT NULL DEFAULT ''");
        }
    }

    $countResult = $conn->query("SELECT COUNT(*) AS total FROM social_links");
    if ($countResult && $countResult->fetch_assoc()['total'] === 0) {
        $defaultLinks = [
            ['github', 'GitHub', 'https://github.com/shubhdeep689', 'github', 1, 1],
            ['linkedin', 'LinkedIn', 'https://www.linkedin.com/', 'linkedin', 1, 2],
            ['whatsapp', 'WhatsApp', 'https://wa.me/919999999999', 'message-circle', 1, 3],
            ['instagram', 'Instagram', 'https://www.instagram.com/', 'instagram', 1, 4]
        ];

        foreach ($defaultLinks as $link) {
            $platform = $link[0];
            $label = $link[1];
            $url = $link[2];
            $icon = $link[3];
            $isVisible = (int) $link[4];
            $sortOrder = (int) $link[5];

            $stmt = $conn->prepare("INSERT INTO social_links (platform, label, url, icon, is_visible, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssii", $platform, $label, $url, $icon, $isVisible, $sortOrder);
            $stmt->execute();
            $stmt->close();
        }
    }
}

function getSocialLinks($conn) {
    if (!$conn || !$conn instanceof mysqli) {
        return [];
    }

    ensureSocialLinksTable($conn);

    $result = $conn->query("SELECT * FROM social_links WHERE is_visible = 1 ORDER BY sort_order ASC, id ASC");
    if (!$result) {
        return [];
    }

    $links = [];
    while ($row = $result->fetch_assoc()) {
        $url = trim((string) ($row['url'] ?? ''));
        if ($url === '') {
            continue;
        }

        $links[] = [
            'id' => (int) ($row['id'] ?? 0),
            'platform' => trim((string) ($row['platform'] ?? '')),
            'label' => trim((string) ($row['label'] ?? '')),
            'url' => $url,
            'icon' => trim((string) ($row['icon'] ?? 'external-link')),
            'is_visible' => (int) ($row['is_visible'] ?? 1),
            'sort_order' => (int) ($row['sort_order'] ?? 0)
        ];
    }

    return $links;
}

function getSocialLinksMap($conn) {
    $links = getSocialLinks($conn);
    $map = [];

    foreach ($links as $link) {
        $platform = strtolower(trim((string) ($link['platform'] ?? '')));
        if ($platform === '') {
            continue;
        }

        $map[$platform] = [
            'platform' => $platform,
            'label' => trim((string) ($link['label'] ?? $platform)),
            'url' => trim((string) ($link['url'] ?? '')),
            'icon' => trim((string) ($link['icon'] ?? 'external-link')),
            'is_visible' => (int) ($link['is_visible'] ?? 1),
            'sort_order' => (int) ($link['sort_order'] ?? 0)
        ];
    }

    return $map;
}
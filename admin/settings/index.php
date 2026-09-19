<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

ensureHeroSettingsTable($conn);
ensureFooterSettingsTable($conn);
ensureResumeSettingsTable($conn);
ensureSocialLinksTable($conn);

$result = $conn->query("SELECT * FROM hero_settings ORDER BY id DESC LIMIT 1");
$footerSettings = getFooterSettings($conn);
$resumeSettings = getResumeSettings($conn);
$heroSettings = [
    'greeting_text' => "Hi, I'm",
    'name_text' => 'Shubhdeep',
    'headline_prefix' => 'Crafting Robust',
    'navbar_tagline' => 'Python & Django',
    'typewriter_words' => "Python & Django\nDjango REST Framework\nREST API\nBackend Systems",
    'homepage_tags' => "Python\nDjango\nMySQL\nREST API",
    'description' => 'Building practical, high-performance web applications with clean Django MVT architecture, secure REST APIs, and responsive modern frontend experiences.',
    'availability_text' => 'Available for freelance & full-time roles'
];

if ($result && $result->num_rows > 0) {
    $heroSettings = $result->fetch_assoc();
}

$socialPlatforms = [
    'github' => ['label' => 'GitHub', 'icon' => 'git-branch'],
    'linkedin' => ['label' => 'LinkedIn', 'icon' => 'linkedin'],
    'instagram' => ['label' => 'Instagram', 'icon' => 'instagram'],
    'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'message-circle'],
    'x' => ['label' => 'X / Twitter', 'icon' => 'twitter'],
    'facebook' => ['label' => 'Facebook', 'icon' => 'facebook'],
    'telegram' => ['label' => 'Telegram', 'icon' => 'send']
];

$socialLinks = getSocialLinks($conn);
$socialMap = [];
foreach ($socialLinks as $social) {
    $socialMap[$social['platform']] = $social;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $greetingText = trim((string) ($_POST['greeting_text'] ?? "Hi, I'm"));
    $nameText = trim((string) ($_POST['name_text'] ?? 'Shubhdeep'));
    $headlinePrefix = trim((string) ($_POST['headline_prefix'] ?? 'Crafting Robust'));
    $navbarTagline = trim((string) ($_POST['navbar_tagline'] ?? 'Python & Django'));
    $typewriterWords = trim((string) ($_POST['typewriter_words'] ?? ''));
    $homepageTags = trim((string) ($_POST['homepage_tags'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $availabilityText = trim((string) ($_POST['availability_text'] ?? 'Available for freelance & full-time roles'));

    $footerBrandName = trim((string) ($_POST['footer_brand_name'] ?? 'Shubhdeep'));
    $footerBrandTagline = trim((string) ($_POST['footer_brand_tagline'] ?? 'Python & Django Developer'));
    $footerCopyright = trim((string) ($_POST['footer_copyright'] ?? 'Crafted with ♥ by Shubhdeep • Python & Django Developer'));
    $footerQuickLinks = trim((string) ($_POST['footer_quick_links'] ?? "Back to Top|/portfolio/index.php#hero\nProjects|/portfolio/projects.php\nSkills|/portfolio/index.php#skills\nContact|/portfolio/contact.php"));
    $resumeUrlInput = trim((string) ($_POST['resume_url'] ?? ''));
    $resumeFileName = trim((string) ($_POST['resume_file_name'] ?? ''));
    $resumeUpload = $_FILES['resume_file'] ?? null;

    if (!empty($resumeUpload['name'])) {
        $uploadDir = __DIR__ . '/../../uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowedMime = ['application/pdf', 'application/octet-stream'];
        $fileMime = mime_content_type($resumeUpload['tmp_name'] ?? '');
        $fileExt = strtolower(pathinfo($resumeUpload['name'], PATHINFO_EXTENSION));

        if ($fileExt !== 'pdf' && !in_array($fileMime, $allowedMime, true)) {
            $message = 'Resume must be a PDF file.';
        } else {
            $targetFile = $uploadDir . '/resume.pdf';
            if (move_uploaded_file($resumeUpload['tmp_name'], $targetFile)) {
                $resumeFileName = 'resume.pdf';
                $resumeUrlInput = '/portfolio/uploads/resume.pdf';
            } else {
                $message = 'Failed to upload the resume file.';
            }
        }
    }

    if ($message === '' && ($greetingText === '' || $nameText === '' || $headlinePrefix === '' || $navbarTagline === '' || $typewriterWords === '' || $homepageTags === '' || $description === '')) {
        $message = 'Please fill in all required hero fields.';
    }

    if ($message === '' && ($footerBrandName === '' || $footerBrandTagline === '' || $footerCopyright === '' || $footerQuickLinks === '')) {
        $message = 'Please fill in all required footer fields.';
    }

    if ($message === '') {
        $heroGreeting = $greetingText;
        $heroName = $nameText;
        $heroHeadline = $headlinePrefix;
        $heroTagline = $navbarTagline;
        $heroTypewriter = $typewriterWords;
        $heroTags = $homepageTags;
        $heroDescription = $description;
        $heroAvailability = $availabilityText;

        $stmt = $conn->prepare(
            "INSERT INTO hero_settings (greeting_text, name_text, headline_prefix, navbar_tagline, typewriter_words, homepage_tags, description, availability_text) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssssss",
            $heroGreeting,
            $heroName,
            $heroHeadline,
            $heroTagline,
            $heroTypewriter,
            $heroTags,
            $heroDescription,
            $heroAvailability
        );

        if ($stmt->execute()) {
            $heroSettings = [
                'greeting_text' => $greetingText,
                'name_text' => $nameText,
                'headline_prefix' => $headlinePrefix,
                'navbar_tagline' => $navbarTagline,
                'typewriter_words' => $typewriterWords,
                'homepage_tags' => $homepageTags,
                'description' => $description,
                'availability_text' => $availabilityText
            ];
            $stmt->close();

            $resumeRecord = $conn->prepare("SELECT id FROM resume_settings ORDER BY id DESC LIMIT 1");
            $resumeRecord->execute();
            $resumeRecordResult = $resumeRecord->get_result();
            $resumeExists = $resumeRecordResult->fetch_assoc();
            $resumeRecord->close();

            $resumeFile = $resumeFileName !== '' ? $resumeFileName : ($resumeSettings['resume_file'] ?? '');
            $resumeLink = $resumeUrlInput !== '' ? $resumeUrlInput : ($resumeSettings['resume_url'] ?? '');

            if ($resumeExists) {
                $resumeStmt = $conn->prepare("UPDATE resume_settings SET resume_file = ?, resume_url = ? WHERE id = ?");
                $resumeStmt->bind_param("ssi", $resumeFile, $resumeLink, $resumeExists['id']);
                $resumeStmt->execute();
                $resumeStmt->close();
            } else {
                $resumeStmt = $conn->prepare("INSERT INTO resume_settings (resume_file, resume_url) VALUES (?, ?)");
                $resumeStmt->bind_param("ss", $resumeFile, $resumeLink);
                $resumeStmt->execute();
                $resumeStmt->close();
            }

            $footerUpdate = $conn->prepare("SELECT id FROM footer_settings ORDER BY id DESC LIMIT 1");
            $footerUpdate->execute();
            $footerResult = $footerUpdate->get_result();
            $footerRow = $footerResult->fetch_assoc();
            $footerUpdate->close();

            if ($footerRow) {
                $footerStmt = $conn->prepare("UPDATE footer_settings SET brand_name = ?, brand_tagline = ?, copyright_text = ?, quick_links = ? WHERE id = ?");
                $footerStmt->bind_param("ssssi", $footerBrandName, $footerBrandTagline, $footerCopyright, $footerQuickLinks, $footerRow['id']);
                $footerStmt->execute();
                $footerStmt->close();
            } else {
                $footerStmt = $conn->prepare("INSERT INTO footer_settings (brand_name, brand_tagline, copyright_text, quick_links) VALUES (?, ?, ?, ?)");
                $footerStmt->bind_param("ssss", $footerBrandName, $footerBrandTagline, $footerCopyright, $footerQuickLinks);
                $footerStmt->execute();
                $footerStmt->close();
            }

            $footerSettings = getFooterSettings($conn);
            $resumeSettings = getResumeSettings($conn);

            foreach ($socialPlatforms as $platform => $meta) {
                $platformUrl = trim((string) ($_POST[$platform . '_url'] ?? ''));
                $platformVisible = isset($_POST[$platform . '_visible']) ? 1 : 0;
                $platformLabel = $meta['label'];
                $platformIcon = trim((string) ($_POST[$platform . '_icon'] ?? $meta['icon']));
                if ($platformIcon === '') {
                    $platformIcon = $meta['icon'];
                }
                $platformSort = array_search($platform, array_keys($socialPlatforms), true) + 1;

                if ($platformUrl === '') {
                    $check = $conn->prepare("SELECT id FROM social_links WHERE platform = ?");
                    $platformKey = $platform;
                    $check->bind_param("s", $platformKey);
                    $check->execute();
                    $existing = $check->get_result()->fetch_assoc();
                    $check->close();

                    if ($existing) {
                        $update = $conn->prepare("UPDATE social_links SET url = '', is_visible = 0 WHERE platform = ?");
                        $update->bind_param("s", $platformKey);
                        $update->execute();
                        $update->close();
                    }
                    continue;
                }

                $check = $conn->prepare("SELECT id FROM social_links WHERE platform = ?");
                $platformKey = $platform;
                $check->bind_param("s", $platformKey);
                $check->execute();
                $existing = $check->get_result()->fetch_assoc();
                $check->close();

                if ($existing) {
                    $update = $conn->prepare("UPDATE social_links SET label = ?, url = ?, icon = ?, is_visible = ?, sort_order = ? WHERE platform = ?");
                    $update->bind_param("sssiss", $platformLabel, $platformUrl, $platformIcon, $platformVisible, $platformSort, $platformKey);
                    $update->execute();
                    $update->close();
                } else {
                    $insert = $conn->prepare("INSERT INTO social_links (platform, label, url, icon, is_visible, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
                    $insert->bind_param("ssssii", $platformKey, $platformLabel, $platformUrl, $platformIcon, $platformVisible, $platformSort);
                    $insert->execute();
                    $insert->close();
                }
            }

            $socialLinks = getSocialLinks($conn);
            $socialMap = [];
            foreach ($socialLinks as $social) { $socialMap[$social['platform']] = $social; }
            header('Location: index.php');
            exit;
        } else {
            $message = 'Failed to save hero settings: ' . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Settings | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<div class="flex min-h-screen">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <main class="flex-1 p-5 md:p-8">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8 rounded-3xl border border-cyan-500/20 bg-gradient-to-r from-cyan-500/10 via-slate-900 to-violet-500/10 p-6 shadow-2xl shadow-cyan-500/5">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">Portfolio Admin</p>
                        <h1 class="mt-2 text-3xl font-bold text-white">Site Settings</h1>
                        <p class="mt-2 max-w-2xl text-sm text-slate-300">Manage the homepage, social links, resume, footer, and the public brand content from one place.</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="/portfolio/admin/dashboard.php" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">Dashboard</a>
                        <a href="/portfolio/" target="_blank" class="rounded-xl bg-cyan-400 px-4 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Preview Site</a>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 rounded-2xl border border-red-400/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-8">
                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 md:p-8">
                    <div class="mb-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-500/10 text-cyan-300">
                            <i data-lucide="home" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-cyan-400">Homepage</p>
                            <h2 class="mt-1 text-xl font-bold text-white">Hero content</h2>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Greeting text</label>
                            <input type="text" name="greeting_text" value="<?= htmlspecialchars($heroSettings['greeting_text'] ?? "Hi, I'm") ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Hi, I'm" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Name</label>
                            <input type="text" name="name_text" value="<?= htmlspecialchars($heroSettings['name_text'] ?? 'Shubhdeep') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Shubhdeep" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Headline prefix</label>
                            <input type="text" name="headline_prefix" value="<?= htmlspecialchars($heroSettings['headline_prefix'] ?? 'Crafting Robust') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Crafting Robust" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Navbar tagline</label>
                            <input type="text" name="navbar_tagline" value="<?= htmlspecialchars($heroSettings['navbar_tagline'] ?? 'Python & Django') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Python & Django" required>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="mb-2 block text-sm font-medium text-slate-300">Animated words</label>
                        <textarea name="typewriter_words" rows="5" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Python & Django&#10;Django REST Framework&#10;REST API" required><?= htmlspecialchars($heroSettings['typewriter_words'] ?? "Python & Django\nDjango REST Framework\nREST API\nBackend Systems") ?></textarea>
                        <p class="mt-2 text-xs text-slate-500">Type one item per line or comma-separated.</p>
                    </div>

                    <div class="mt-5">
                        <label class="mb-2 block text-sm font-medium text-slate-300">Homepage tech tags</label>
                        <textarea name="homepage_tags" rows="4" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Python&#10;Django&#10;MySQL&#10;REST API" required><?= htmlspecialchars($heroSettings['homepage_tags'] ?? "Python\nDjango\nMySQL\nREST API") ?></textarea>
                        <p class="mt-2 text-xs text-slate-500">Type one tag per line or comma-separated.</p>
                    </div>

                    <div class="mt-5">
                        <label class="mb-2 block text-sm font-medium text-slate-300">Description</label>
                        <textarea name="description" rows="4" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Building practical..." required><?= htmlspecialchars($heroSettings['description'] ?? 'Building practical, high-performance web applications with clean Django MVT architecture, secure REST APIs, and responsive modern frontend experiences.') ?></textarea>
                    </div>

                    <div class="mt-5 max-w-xl">
                        <label class="mb-2 block text-sm font-medium text-slate-300">Availability text</label>
                        <input type="text" name="availability_text" value="<?= htmlspecialchars($heroSettings['availability_text'] ?? 'Available for freelance & full-time roles') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Available for freelance & full-time roles" required>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 md:p-8">
                    <div class="mb-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-amber-400/20 bg-amber-500/10 text-amber-300">
                            <i data-lucide="file-text" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-amber-400">Resume</p>
                            <h2 class="mt-1 text-xl font-bold text-white">Resume & download</h2>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Upload PDF resume</label>
                            <input type="file" name="resume_file" accept="application/pdf" class="w-full rounded-xl border border-dashed border-white/10 bg-slate-900 px-4 py-3 text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-950" />
                            <p class="mt-2 text-xs text-slate-500">Use a PDF for the most reliable download experience.</p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Resume URL</label>
                            <input type="url" name="resume_url" value="<?= htmlspecialchars($resumeSettings['resume_url'] ?? '') ?>" placeholder="https://example.com/resume.pdf" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" />
                        </div>
                    </div>

                    <?php if (!empty($resumeSettings['resume_file']) || !empty($resumeSettings['resume_url'])): ?>
                        <div class="mt-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                            Current resume: <a href="<?= htmlspecialchars(getResumePublicUrl($conn)) ?>" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">Open / download</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 md:p-8">
                    <div class="mb-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-500/10 text-violet-300">
                            <i data-lucide="layout-template" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-violet-400">Footer</p>
                            <h2 class="mt-1 text-xl font-bold text-white">Branding & quick links</h2>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Brand name</label>
                            <input type="text" name="footer_brand_name" value="<?= htmlspecialchars($footerSettings['brand_name'] ?? 'Shubhdeep') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Shubhdeep" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-300">Brand tagline</label>
                            <input type="text" name="footer_brand_tagline" value="<?= htmlspecialchars($footerSettings['brand_tagline'] ?? 'Python & Django Developer') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Python & Django Developer" required>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="mb-2 block text-sm font-medium text-slate-300">Copyright text</label>
                        <input type="text" name="footer_copyright" value="<?= htmlspecialchars($footerSettings['copyright_text'] ?? 'Crafted with ♥ by Shubhdeep • Python & Django Developer') ?>" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Crafted with ♥ by Shubhdeep • Python & Django Developer" required>
                    </div>

                    <div class="mt-5">
                        <label class="mb-2 block text-sm font-medium text-slate-300">Quick links</label>
                        <textarea name="footer_quick_links" rows="5" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none transition focus:border-cyan-400" placeholder="Back to Top|/portfolio/index.php#hero&#10;Projects|/portfolio/projects.php&#10;Contact|/portfolio/contact.php" required><?= htmlspecialchars($footerSettings['quick_links'] ?? "Back to Top|/portfolio/index.php#hero\nProjects|/portfolio/projects.php\nSkills|/portfolio/index.php#skills\nContact|/portfolio/contact.php") ?></textarea>
                        <p class="mt-2 text-xs text-slate-500">Format each link as Label|URL on a new line.</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 md:p-8">
                    <div class="mb-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-pink-400/20 bg-pink-500/10 text-pink-300">
                            <i data-lucide="share-2" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-pink-400">Social</p>
                            <h2 class="mt-1 text-xl font-bold text-white">Social media links</h2>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <?php foreach ($socialPlatforms as $platform => $meta): ?>
                            <?php $current = $socialMap[$platform] ?? ['url' => '', 'is_visible' => 1]; ?>
                            <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-300">
                                            <i data-lucide="<?= htmlspecialchars($meta['icon']) ?>" class="h-4 w-4"></i>
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-white"><?= htmlspecialchars($meta['label']) ?></p>
                                            <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500"><?= htmlspecialchars($platform) ?></p>
                                        </div>
                                    </div>

                                    <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                                        <input type="checkbox" name="<?= htmlspecialchars($platform) ?>_visible" value="1" <?= (!empty($current['url']) && (int)($current['is_visible'] ?? 1) === 1) ? 'checked' : '' ?> class="h-4 w-4 rounded border-white/10 bg-slate-800 text-cyan-400">
                                        Visible
                                    </label>
                                </div>

                                <div class="mt-3">
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Icon or logo URL</label>
                                    <input type="text" name="<?= htmlspecialchars($platform) ?>_icon" value="<?= htmlspecialchars($current['icon'] ?? $meta['icon']) ?>" placeholder="lucide:github or https://example.com/logo.png" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white outline-none transition focus:border-cyan-400">
                                </div>

                                <input type="url" name="<?= htmlspecialchars($platform) ?>_url" value="<?= htmlspecialchars($current['url'] ?? '') ?>" placeholder="https://" class="mt-3 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white outline-none transition focus:border-cyan-400">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex flex-col gap-3 pb-6 sm:flex-row">
                    <button type="submit" class="rounded-xl bg-cyan-400 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Save Site Settings</button>
                    <a href="/portfolio/" target="_blank" class="rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm text-slate-200 transition hover:bg-white/10">Preview site</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>

<?php
require_once __DIR__ . '/db.php';

$pageTitle = $pageTitle ?? "Shubhdeep | Python & Django Developer";
$siteHeroSettings = $siteHeroSettings ?? getHeroSettings($conn);
$siteNavbarTagline = trim((string)($siteHeroSettings['navbar_tagline'] ?? 'Python & Django'));

if (!function_exists('renderSocialIconHtml')) {
    function renderSocialIconHtml($icon, $class = 'h-4 w-4') {
        $name = strtolower(trim((string) ($icon ?? '')));
        $className = htmlspecialchars((string) $class, ENT_QUOTES, 'UTF-8');

        if ($name === '' || $name === 'none' || $name === 'null') {
            return '<span class="' . $className . ' inline-block rounded-full bg-white/5"></span>';
        }

        if (str_starts_with($name, 'lucide:')) {
            $name = substr($name, 7);
        }

        if (preg_match('/^(https?:)?\/\//i', $name) || preg_match('/^data:image\//i', $name) || preg_match('/^\.?\//', $name) || preg_match('/\.(png|jpe?g|svg|webp|gif|ico)(\?.*)?$/i', $name)) {
            $encodedUrl = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            return '<img src="' . $encodedUrl . '" alt="icon" class="' . $className . ' object-contain rounded-sm" loading="lazy" />';
        }

        if ($name === 'linkedin') {
            return '<svg viewBox="0 0 24 24" fill="currentColor" class="' . $className . '" aria-hidden="true"><path d="M6.94 8.6A1.57 1.57 0 1 1 6.94 5.46a1.57 1.57 0 0 1 0 3.14ZM5.5 10.16h2.88v7.39H5.5zm4.4 0h2.76v1.06h.04c.38-.73 1.31-1.5 2.7-1.5 2.89 0 3.42 1.9 3.42 4.36v3.47h-2.88v-3.22c0-1-.03-2.29-1.4-2.29-1.41 0-1.64 1.1-1.64 2.23v3.28H9.9z"/></svg>';
        }

        $safeIcon = $name !== '' ? $name : 'external-link';
        return '<i data-lucide="' . htmlspecialchars($safeIcon, ENT_QUOTES, 'UTF-8') . '" class="' . $className . '"></i>';
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth dark">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <meta name="description"
        content="Portfolio of Shubhdeep - Python & Django Developer specializing in robust backend engineering, RESTful APIs, relational databases, and modern interactive web experiences.">

    <meta name="keywords"
        content="Shubhdeep, Python Developer, Django Developer, Portfolio, Backend Engineer, MySQL, PostgreSQL, Web Developer, Full-Stack">

    <meta name="author" content="Shubhdeep">

    <!-- OpenGraph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Shubhdeep | Python & Django Developer">
    <meta property="og:description"
        content="Building robust, scalable & practical web applications with high-performance backends and modern interfaces.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',

            theme: {
                extend: {

                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1'
                        },

                        space: {
                            900: '#060913',
                            850: '#090e1c',
                            800: '#0c1224',
                            750: '#10172e',
                            700: '#161f3d'
                        }
                    },

                    fontFamily: {
                        sans: [
                            '"Plus Jakarta Sans"',
                            'sans-serif'
                        ],

                        mono: [
                            '"JetBrains Mono"',
                            'monospace'
                        ]
                    }
                }
            }
        };
    </script>

    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Spline -->
    <script
        type="module"
        src="https://unpkg.com/@splinetool/viewer@latest/build/spline-viewer.js">
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/portfolio/css/style.css">

</head>

<body class="bg-[#060913] text-slate-100 antialiased selection:bg-cyan-500/30 selection:text-cyan-300">

    <!-- Ambient Background -->
    <div class="ambient-mesh">

        <div class="ambient-blob-1"></div>
        <div class="ambient-blob-2"></div>
        <div class="ambient-blob-3"></div>

    </div>

    <!-- Grid -->
    <div class="fixed inset-0 pointer-events-none z-0 bg-grid-pattern opacity-40"></div>

    <!-- Toast -->
    <div id="toast-container"></div>

    <!-- Navbar -->
    <?php include __DIR__ . '/navbar.php'; ?>
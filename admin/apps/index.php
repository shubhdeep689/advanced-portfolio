<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Apps | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<div class="flex min-h-screen">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <main class="flex-1 p-5 md:p-8">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">Personal Tools</p>
                <h1 class="mt-2 text-3xl font-bold">Mini Apps</h1>
                <p class="mt-2 text-sm text-slate-400">A quick launcher for your own utilities and workflows.</p>
            </div>

            <a href="/portfolio/admin/dashboard.php" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 transition hover:bg-white/5">
                Back to Dashboard
            </a>
        </div>

        <?php
        $apps = [
            [
                'name' => 'Quick Notes',
                'url' => 'notepad.php',
                'tag' => 'Quick Notes',
                'accent' => 'cyan',
                'angle' => -90,
            ],
            [
                'name' => 'Text Tools',
                'url' => 'converter.php',
                'tag' => 'Text Tools',
                'accent' => 'purple',
                'angle' => -30,
            ],
            [
                'name' => 'Habit Tracker',
                'url' => 'habit-tracker.php',
                'tag' => 'Habit Tracker',
                'accent' => 'cyan',
                'angle' => 30,
            ],
            [
                'name' => 'Add New Tool',
                'url' => '#',
                'tag' => 'Add New Tool',
                'accent' => 'slate',
                'angle' => 90,
            ],
        ];
        ?>

        <div class="mx-auto flex min-h-[440px] max-w-4xl items-center justify-center">
            <div class="radial-menu relative h-[320px] w-[320px] sm:h-[380px] sm:w-[380px]">
                <?php foreach ($apps as $index => $app): ?>
                    <?php
                    $accentMap = [
                        'cyan' => ['bg' => 'bg-cyan-500/12', 'text' => 'text-cyan-200', 'border' => 'border-cyan-500/40', 'glow' => 'shadow-cyan-500/20'],
                        'purple' => ['bg' => 'bg-purple-500/12', 'text' => 'text-purple-200', 'border' => 'border-purple-500/40', 'glow' => 'shadow-purple-500/20'],
                        'slate' => ['bg' => 'bg-slate-700/20', 'text' => 'text-slate-300', 'border' => 'border-slate-600/40', 'glow' => 'shadow-slate-500/20'],
                    ];
                    $theme = $accentMap[$app['accent']] ?? $accentMap['slate'];
                    $distance = 140 + ($index % 2) * 18;
                    ?>
                    <button
                        type="button"
                        class="radial-item absolute left-1/2 top-1/2 flex -translate-x-1/2 -translate-y-1/2 flex-col items-center justify-center gap-2 rounded-2xl border px-2 py-2 text-center shadow-xl transition duration-300 <?= $theme['bg'] ?> <?= $theme['text'] ?> <?= $theme['border'] ?> <?= $theme['glow'] ?> <?= $app['url'] === '#' ? 'cursor-not-allowed opacity-60' : 'hover:-translate-y-1' ?>"
                        style="--angle: <?= $app['angle'] ?>deg; --distance: <?= $distance ?>px;"
                        data-url="<?= htmlspecialchars($app['url']) ?>"
                        aria-label="<?= htmlspecialchars($app['name']) ?>"
                        <?= $app['url'] === '#' ? 'disabled' : '' ?>
                    >
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-950/80 text-base font-bold shadow-inner shadow-white/5">
                            <?= strtoupper(substr($app['name'], 0, 1)) ?>
                        </span>
                        <span class="text-[9px] font-medium uppercase tracking-[0.12em] text-slate-200"><?= htmlspecialchars($app['tag']) ?></span>
                    </button>
                <?php endforeach; ?>

                <button
                    type="button"
                    id="appsToggle"
                    class="radial-toggle absolute left-1/2 top-1/2 flex h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-cyan-400/40 bg-cyan-400 text-2xl font-bold text-slate-950 shadow-[0_0_35px_rgba(34,211,238,0.35)] transition duration-300 hover:scale-105"
                    aria-label="Toggle mini apps menu"
                    aria-expanded="false"
                >
                    <span id="toggleIcon">+</span>
                </button>
            </div>
        </div>
    </main>
</div>

<style>
    .radial-item {
        width: 94px;
        height: 94px;
        transform: translate(-50%, -50%) rotate(var(--angle)) translateX(0) rotate(calc(var(--angle) * -1));
        opacity: 0;
        pointer-events: none;
        z-index: 1;
    }

    .radial-menu.open .radial-item {
        opacity: 1;
        pointer-events: auto;
        transform: translate(-50%, -50%) rotate(var(--angle)) translateX(var(--distance)) rotate(calc(var(--angle) * -1));
    }

    .radial-item:hover {
        transform: translate(-50%, -50%) rotate(var(--angle)) translateX(var(--distance)) rotate(calc(var(--angle) * -1)) scale(1.06);
    }

    .radial-toggle {
        z-index: 3;
    }

    .radial-menu.open .radial-toggle {
        transform: translate(-50%, -50%) rotate(45deg);
    }

    @media (max-width: 640px) {
        .radial-menu {
            transform: scale(0.9);
        }
    }
</style>

<script>
    const menu = document.querySelector('.radial-menu');
    const toggle = document.getElementById('appsToggle');
    const toggleIcon = document.getElementById('toggleIcon');

    if (menu && toggle && toggleIcon) {
        toggle.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggleIcon.textContent = isOpen ? '×' : '+';
        });

        document.querySelectorAll('.radial-item').forEach((button) => {
            button.addEventListener('click', () => {
                const url = button.dataset.url;
                if (!url || url === '#') {
                    return;
                }

                window.location.href = url;
            });
        });
    }
</script>
</body>
</html>

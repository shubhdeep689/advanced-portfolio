<?php

function isSidebarActive($currentPath, $patterns)
{
    $normalized = strtolower((string) $currentPath);

    foreach ($patterns as $pattern) {
        $pattern = strtolower((string) $pattern);

        if ($pattern === '' || $normalized === '') {
            continue;
        }

        if ($normalized === $pattern || str_contains($normalized, $pattern)) {
            return true;
        }
    }

    return false;
}

$currentPagePath = strtolower((string) ($_SERVER['PHP_SELF'] ?? ''));

?>

<aside class="hidden w-64 shrink-0 border-r border-white/10 bg-slate-950 lg:block">

    <div class="sticky top-0 flex h-screen flex-col">

        <div class="border-b border-white/10 px-6 py-6">

            <a
                href="/portfolio/admin/dashboard.php"
                class="text-xl font-bold text-white"
            >
                Shubhdeep<span class="text-cyan-400">.</span>
            </a>

            <p class="mt-1 text-xs text-slate-500">
                Portfolio Admin
            </p>

        </div>


        <nav class="flex-1 space-y-1 p-4">

            <?php
                $navItems = [
                    ['label' => 'Dashboard', 'url' => '/portfolio/admin/dashboard.php', 'patterns' => ['/portfolio/admin/dashboard.php']],
                    ['label' => 'Projects', 'url' => '/portfolio/admin/projects/', 'patterns' => ['/portfolio/admin/projects/', '/portfolio/admin/projects/index.php', '/portfolio/admin/projects/add.php', '/portfolio/admin/projects/edit.php']],
                    ['label' => 'Fun Space Games', 'url' => '/portfolio/admin/fun-games/', 'patterns' => ['/portfolio/admin/fun-games/']],
                    ['label' => 'Skills', 'url' => '/portfolio/admin/skills/', 'patterns' => ['/portfolio/admin/skills/', '/portfolio/admin/skills/index.php', '/portfolio/admin/skills/add.php', '/portfolio/admin/skills/edit.php']],
                    ['label' => 'Offerings', 'url' => '/portfolio/admin/offerings/', 'patterns' => ['/portfolio/admin/offerings/', '/portfolio/admin/offerings/index.php', '/portfolio/admin/offerings/add.php', '/portfolio/admin/offerings/edit.php']],
                    ['label' => 'Education', 'url' => '/portfolio/admin/education/', 'patterns' => ['/portfolio/admin/education/', '/portfolio/admin/education/index.php', '/portfolio/admin/education/add.php', '/portfolio/admin/education/edit.php']],
                    ['label' => 'Experience', 'url' => '/portfolio/admin/experience/', 'patterns' => ['/portfolio/admin/experience/', '/portfolio/admin/experience/index.php', '/portfolio/admin/experience/add.php', '/portfolio/admin/experience/edit.php']],
                    ['label' => 'Contact', 'url' => '/portfolio/admin/contact/', 'patterns' => ['/portfolio/admin/contact/', '/portfolio/admin/contact/index.php', '/portfolio/admin/contact/add.php', '/portfolio/admin/contact/edit.php']],
                    ['label' => 'Mini Apps', 'url' => '/portfolio/admin/apps/', 'patterns' => ['/portfolio/admin/apps/', '/portfolio/admin/apps/index.php', '/portfolio/admin/apps/notepad.php', '/portfolio/admin/apps/converter.php', '/portfolio/admin/apps/habit-tracker.php']],
                    ['label' => 'Settings', 'url' => '/portfolio/admin/settings/', 'patterns' => ['/portfolio/admin/settings/', '/portfolio/admin/settings/index.php']],
                ];
            ?>

            <?php foreach ($navItems as $item): ?>
                <?php $isActive = isSidebarActive($currentPagePath, $item['patterns']); ?>
                <a
                    href="<?= htmlspecialchars($item['url']) ?>"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?= $isActive ? 'bg-cyan-500/10 text-cyan-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>"
                >
                    <?= htmlspecialchars($item['label']) ?>
                </a>
            <?php endforeach; ?>

        </nav>


        <div class="border-t border-white/10 p-4">

            <a
                href="/portfolio/"
                target="_blank"
                class="mb-2 block rounded-xl px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white"
            >
                View Website →
            </a>

            <a
                href="/portfolio/admin/logout.php"
                class="block rounded-xl px-4 py-3 text-sm font-medium text-red-400 transition hover:bg-red-500/10"
            >
                Logout
            </a>

        </div>

    </div>

</aside>
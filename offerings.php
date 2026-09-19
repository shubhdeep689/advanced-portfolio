<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = "Offerings | Shubhdeep";
include __DIR__ . '/includes/header.php';

$offerings = getOfferings($conn);

if (empty($offerings)) {
    $offerings = [
        [
            'title' => 'AI Apps',
            'category' => 'AI Solutions',
            'description' => 'AI-powered features and applications designed to make websites and business workflows smarter and more useful.',
            'icon' => 'brain-circuit',
        ],
        [
            'title' => 'Websites & Web Apps',
            'category' => 'Web Development',
            'description' => 'Modern responsive websites and full web applications with clean interfaces, backend functionality and databases.',
            'icon' => 'monitor-smartphone',
        ],
        [
            'title' => 'Academic & Project Support',
            'category' => 'Mentorship',
            'description' => 'Guidance for academic projects, prototyping, and practical implementation for learning and portfolio building.',
            'icon' => 'graduation-cap',
        ],
    ];
}

$palette = [
    'cyan' => ['glow' => 'bg-cyan-400/10', 'border' => 'border-cyan-400/30', 'text' => 'text-cyan-400', 'icon-bg' => 'from-cyan-400/10 to-blue-500/10', 'shadow' => 'shadow-cyan-500/10', 'link' => 'text-cyan-400'],
    'blue' => ['glow' => 'bg-blue-500/10', 'border' => 'border-blue-400/30', 'text' => 'text-blue-400', 'icon-bg' => 'from-blue-400/10 to-purple-500/10', 'shadow' => 'shadow-blue-500/10', 'link' => 'text-blue-400'],
    'purple' => ['glow' => 'bg-purple-500/10', 'border' => 'border-purple-400/30', 'text' => 'text-purple-400', 'icon-bg' => 'from-purple-400/10 to-pink-500/10', 'shadow' => 'shadow-purple-500/10', 'link' => 'text-purple-400'],
];
?>

<!-- =========================================================================
     OFFERINGS SECTION
     ========================================================================= -->
<section
    id="offerings"
    class="relative min-h-screen overflow-hidden px-5 py-24 sm:px-8 lg:px-12"
>

    <div class="pointer-events-none absolute -left-40 top-20 h-[500px] w-[500px] rounded-full bg-cyan-500/10 blur-[130px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-[600px] w-[600px] rounded-full bg-purple-600/10 blur-[150px]"></div>
    <div class="pointer-events-none absolute left-1/2 top-1/2 h-[450px] w-[450px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-500/5 blur-[130px]"></div>

    <div class="relative z-10 mx-auto max-w-7xl">

        <div class="mx-auto mb-16 max-w-3xl text-center">
            <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/[0.06] px-4 py-2 font-mono text-[10px] uppercase tracking-widest text-cyan-300 backdrop-blur-xl">
                <span class="relative flex h-2 w-2">
                    <span class="absolute h-full w-full animate-ping rounded-full bg-emerald-400 opacity-70"></span>
                    <span class="relative h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>
                What I Offer
            </div>

            <h1 class="text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                Ideas into
                <span class="bg-gradient-to-r from-cyan-300 via-blue-400 to-purple-500 bg-clip-text text-transparent">
                    digital solutions.
                </span>
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-slate-400 sm:text-base">
                From AI-powered applications to modern websites and academic projects, I build practical solutions focused on real-world use.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <?php foreach ($offerings as $index => $offering): ?>
                <?php
                    $iconName = trim((string) ($offering['icon'] ?? 'sparkles'));
                    $iconName = $iconName !== '' ? $iconName : 'sparkles';
                    $key = ['cyan', 'blue', 'purple'][($index % 3)];
                    $theme = $palette[$key];
                ?>
                <article class="offering-card group relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-b from-slate-900/95 to-slate-950 p-7 backdrop-blur-2xl transition-all duration-500 hover:-translate-y-2 hover:border-cyan-400/30 hover:shadow-2xl hover:shadow-cyan-500/10">
                    <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full <?= htmlspecialchars($theme['glow']) ?> blur-[80px] transition-all duration-500 group-hover:scale-110"></div>

                    <div class="absolute right-7 top-7 font-mono text-[10px] tracking-widest text-slate-700">
                        <?= sprintf('%02d', $index + 1) ?>
                    </div>

                    <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl border <?= htmlspecialchars($theme['border']) ?> bg-gradient-to-br <?= htmlspecialchars($theme['icon-bg']) ?> <?= htmlspecialchars($theme['text']) ?> shadow-lg <?= htmlspecialchars($theme['shadow']) ?> transition-all duration-500 group-hover:scale-110 group-hover:rotate-3">
                        <?= renderSocialIconHtml($iconName, 'h-7 w-7') ?>
                    </div>

                    <div class="relative mt-7">
                        <p class="font-mono text-[10px] uppercase tracking-[0.2em] <?= htmlspecialchars($theme['text']) ?>">
                            <?= htmlspecialchars($offering['category'] ?: 'Service') ?>
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-white">
                            <?= htmlspecialchars($offering['title']) ?>
                        </h2>

                        <p class="mt-4 text-sm leading-7 text-slate-400">
                            <?= htmlspecialchars($offering['description']) ?>
                        </p>

                        <?php if (!empty($offering['features'])): ?>
                            <div class="mt-7 space-y-3">
                                <?php foreach ($offering['features'] as $feature): ?>
                                    <div class="flex items-center gap-3 text-sm text-slate-300">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-cyan-400/10 text-cyan-400">
                                            <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                        </span>
                                        <?= htmlspecialchars($feature) ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <a href="/portfolio/contact.php" class="mt-8 inline-flex items-center gap-2 font-mono text-xs font-semibold <?= htmlspecialchars($theme['link']) ?> transition-all hover:gap-3">
                            Discuss this service
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>


<?php
require_once __DIR__ . '/includes/db.php';

ensureSkillLevelColumn($conn);

$pageTitle = "Shubhdeep | Python & Django Developer";
include __DIR__ . '/includes/header.php';

$heroSettings = getHeroSettings($conn);
$resumeSettings = getResumeSettings($conn);
$siteHeroSettings = $heroSettings;
$siteNavbarTagline = trim((string)($heroSettings['navbar_tagline'] ?? 'Python & Django'));
$resumeUrl = getResumePublicUrl($conn);
$homepageTags = [];
foreach (preg_split('/\r\n|\n|,/', (string) ($heroSettings['homepage_tags'] ?? "Python\nDjango\nMySQL\nREST API")) as $tag) {
    $clean = trim((string) $tag);
    if ($clean !== '') {
        $homepageTags[] = $clean;
    }
}
if (empty($homepageTags)) {
    $homepageTags = ['Python', 'Django', 'MySQL', 'REST API'];
}
$socialLinksMap = getSocialLinksMap($conn);
$skillsResult = $conn->query("SELECT * FROM skills ORDER BY display_order ASC, id ASC");
$homepageSkills = [];

if ($skillsResult) {
    while ($skill = $skillsResult->fetch_assoc()) {
        $name = trim((string)($skill['name'] ?? ''));
        $rawCategories = trim((string)($skill['category'] ?? ''));

        if ($name === '') {
            continue;
        }

        $categories = [];
        if ($rawCategories !== '') {
            foreach (explode(',', $rawCategories) as $categoryItem) {
                $normalized = strtolower(trim($categoryItem));
                if ($normalized === '') {
                    continue;
                }

                if (in_array($normalized, ['backend', 'database', 'frontend', 'tools'], true)) {
                    $categories[] = $normalized;
                }
            }
        }

        if (empty($categories)) {
            $categories[] = 'backend';
        }

        $homepageSkills[] = [
            'name' => $name,
            'category' => $categories[0],
            'categories' => $categories,
            'level' => max(0, min(100, (int)($skill['level'] ?? 85))),
            'icon' => $skill['icon'] ?? ''
        ];
    }
}
?>

<script>
    window.HOMEPAGE_SKILLS = <?= json_encode($homepageSkills, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    window.HERO_SETTINGS = <?= json_encode($heroSettings, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    window.PORTFOLIO_SOCIALS = <?= json_encode($socialLinksMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
</script>

<!-- =========================================================================
     HERO SECTION — 2 COLUMN PREMIUM DEVELOPER LAYOUT
     ========================================================================= -->
<section
    id="hero"
    class="relative min-h-screen overflow-hidden
           px-4 pt-24 pb-16
           sm:px-6
           lg:px-8"
>

    <!-- ================================================================
         HERO SPOTLIGHT
         ================================================================ -->
    <div
        id="hero-spotlight"
        class="pointer-events-none absolute left-1/2 top-1/2
               z-0 h-[650px] w-[650px]
               -translate-x-1/2 -translate-y-1/2
               rounded-full opacity-40
               transition-opacity duration-300"
        style="
            background:
            radial-gradient(
                circle,
                rgba(56, 189, 248, 0.25) 0%,
                rgba(99, 102, 241, 0.12) 40%,
                transparent 70%
            );
            filter: blur(50px);
        "
    ></div>


    <!-- ================================================================
         HERO CONTAINER
         ================================================================ -->
    <div
        class="relative z-10 mx-auto grid min-h-[calc(100vh-140px)]
               max-w-7xl
               items-center
               gap-16
               lg:grid-cols-[1.1fr_0.9fr]
               lg:gap-10"
    >

        <!-- ============================================================
             LEFT — HERO CONTENT
             ============================================================ -->
        <div class="text-center lg:text-left">

            <!-- Status Badge -->
            <div
                class="mb-7 inline-flex items-center gap-2.5
                       rounded-full
                       border border-cyan-500/30
                       bg-slate-900/80
                       px-4 py-1.5
                       shadow-lg shadow-cyan-500/10
                       backdrop-blur-xl"
            >

                <span
                    class="status-pulse
                           h-2.5 w-2.5
                           rounded-full
                           bg-emerald-400"
                ></span>

                <span
                    class="font-mono text-xs
                           font-medium tracking-wide
                           text-slate-300"
                >
                    <?= htmlspecialchars($heroSettings['availability_text']) ?>
                </span>

                <span
                    class="font-mono text-xs
                           text-cyan-400/80"
                >
                    ●
                </span>

            </div>


            <!-- ========================================================
                 MAIN HEADLINE
                 ======================================================== -->
           <h1
    class="mb-5
           text-3xl font-extrabold
           leading-[1.08]
           tracking-tight
           text-white
           sm:text-3xl
           md:text-4xl
           lg:text-5xl"
>

    <?= htmlspecialchars($heroSettings['greeting_text']) ?>

    <span class="gradient-text-hero">
        <?= htmlspecialchars($heroSettings['name_text']) ?>
    </span>

    <br>

    <span
        class="mt-2 block
               text-xl font-bold
               text-slate-300
               sm:text-1xl
               md:text-2xl
               lg:text-3xl"
    >

        <?= htmlspecialchars($heroSettings['headline_prefix']) ?>

        <span
            id="typewriter-text"
            class="gradient-text-cyan
                   underline
                   decoration-cyan-500/40
                   underline-offset-4"
        >
            <?= htmlspecialchars($heroSettings['typewriter_words'][0] ?? 'Python & Django') ?>
        </span>

        <span
            class="ml-1 inline-block
                   h-5 w-1
                   animate-pulse
                   bg-cyan-400
                   align-middle
                   sm:h-7"
        ></span>

    </span>

</h1>


            <!-- ========================================================
                 DESCRIPTION
                 ======================================================== -->
            <p
                class="mx-auto mb-9
                       max-w-2xl
                       text-base
                       leading-relaxed
                       text-slate-400
                       sm:text-lg
                       lg:mx-0"
            >

                <?= htmlspecialchars($heroSettings['description']) ?>

            </p>


            <!-- ========================================================
                 ACTION BUTTONS
                 ======================================================== -->
            <div
                class="mb-10 flex flex-wrap
                       items-center
                       justify-center
                       gap-4
                       lg:justify-start"
            >

                <?php if ($resumeUrl !== '#'): ?>
                    <a
                        href="<?= htmlspecialchars($resumeUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        download
                        class="btn-gradient-primary
                               group flex items-center gap-2.5
                               rounded-xl
                               px-7 py-3.5
                               text-sm font-semibold"
                    >
                        <i data-lucide="download" class="h-4 w-4"></i>
                        <span>Download Resume</span>
                    </a>

                    <a
                        href="<?= htmlspecialchars($resumeUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-glass
                               flex items-center gap-2.5
                               rounded-xl
                               px-7 py-3.5
                               text-sm font-semibold"
                    >
                        <i data-lucide="file-text" class="h-4 w-4 text-cyan-400"></i>
                        <span>View Resume</span>
                    </a>
                <?php endif; ?>

                <a
                    href="/portfolio/projects.php"
                    class="btn-gradient-primary
                           group flex items-center gap-2.5
                           rounded-xl
                           px-7 py-3.5
                           text-sm font-semibold"
                >

                    <span>
                        Explore Featured Projects
                    </span>

                    <i
                        data-lucide="arrow-down"
                        class="h-4 w-4
                               transition-transform
                               group-hover:translate-y-1"
                    ></i>

                </a>

                <a
                    href="/portfolio/contact.php"
                    class="btn-glass
                           flex items-center gap-2.5
                           rounded-xl
                           px-7 py-3.5
                           text-sm font-semibold"
                >

                    <i
                        data-lucide="mail"
                        class="h-4 w-4
                               text-cyan-400"
                    ></i>

                    <span>
                        Get in Touch
                    </span>

                </a>

            </div>


            <!-- ========================================================
                 SMALL TECH INDICATORS
                 ======================================================== -->
            <div
                class="flex flex-wrap
                       items-center
                       justify-center
                       gap-2.5
                       lg:justify-start"
            >

                <?php foreach ($homepageTags as $tag): ?>
                    <span
                        class="rounded-full
                               border border-white/[0.08]
                               bg-white/[0.025]
                               px-3 py-1.5
                               font-mono text-[11px]
                               text-slate-400"
                    >
                        <?= htmlspecialchars($tag) ?>
                    </span>
                <?php endforeach; ?>

            </div>

        </div>


        <!-- ============================================================
             RIGHT — PROFILE IMAGE
             ============================================================ -->
        <div
            class="relative flex
                   min-h-[500px]
                   items-center
                   justify-center
                   lg:min-h-[600px]"
        >

            <!-- ========================================================
                 IMAGE SPOTLIGHT / GLOW
                 ======================================================== -->
            <div
                class="absolute
                       h-[420px] w-[420px]
                       rounded-full
                       bg-[radial-gradient(circle,rgba(56,189,248,0.18),rgba(168,85,247,0.10)_45%,transparent_70%)]
                       blur-3xl"
            ></div>


            <!-- ========================================================
                 ARROW
                 ======================================================== -->
            <div
                class="absolute
                       -left-2
                       top-20
                       z-20
                       hidden
                       w-48
                       -rotate-6
                       xl:block"
            >

                <svg
                    viewBox="0 0 180 100"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-auto w-full overflow-visible"
                    aria-hidden="true"
                >

                    <path
                        d="M8 82 C42 12, 105 5, 154 43"
                        stroke="url(#heroArrowGradient)"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-dasharray="5 6"
                    />

                    <path
                        d="M145 31 L157 43 L141 47"
                        stroke="url(#heroArrowGradient)"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />

                    <defs>

                        <linearGradient
                            id="heroArrowGradient"
                            x1="0"
                            y1="0"
                            x2="180"
                            y2="100"
                            gradientUnits="userSpaceOnUse"
                        >

                            <stop
                                stop-color="#38bdf8"
                            />

                            <stop
                                offset="1"
                                stop-color="#a855f7"
                            />

                        </linearGradient>

                    </defs>

                </svg>


                <span
                    class="absolute
                           left-2
                           top-[72px]
                           whitespace-nowrap
                           font-mono
                           text-sm
                           italic
                           text-slate-500"
                >
                    That's me →
                </span>

            </div>


            <!-- ========================================================
                 IMAGE FRAME
                 ======================================================== -->
            <div
                class="profile-card group relative h-[430px] w-[310px] overflow-visible rounded-[30px] bg-gradient-to-br from-cyan-400/60 via-purple-500/40 to-white/[0.08] p-px shadow-[0_30px_80px_rgba(0,0,0,0.45)] transition-all duration-300 ease-out hover:scale-[1.02] active:scale-[1.03] sm:h-[480px] sm:w-[350px]"
            >

                <div
                    class="relative h-full w-full overflow-hidden rounded-[29px] bg-[#0b1120]"
                >

                    <img
                        id="profileSlider"
                        src="images/shubh/shubh1.jpeg"
                        alt="Shubhdeep Singh"
                        class="relative z-10 h-full w-full object-cover saturate-90 contrast-[1.03] opacity-100 transition-all duration-700 ease-out group-hover:scale-[1.025] group-hover:saturate-100 group-active:scale-[1.04]"
                    />

                </div>

            </div>


            <!-- ========================================================
                 FLOATING STATUS
                 ======================================================== -->
            <div
                class="absolute
                       bottom-7
                       right-0
                       z-30
                       flex items-center gap-3
                       rounded-2xl
                       border border-cyan-400/25
                       bg-slate-950/80
                       px-3 py-2.5
                       text-[11px]
                       font-medium
                       text-slate-200
                       shadow-[0_18px_45px_rgba(34,211,238,0.14)]
                       ring-1 ring-white/5
                       backdrop-blur-xl
                       sm:right-2
                       lg:right-0"
            >

                <span
                    class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-cyan-300"
                >
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                    </span>
                    New
                </span>

                <span class="bg-gradient-to-r from-cyan-300 via-sky-300 to-violet-300 bg-clip-text font-semibold tracking-wide text-transparent">
                    Building something new
                </span>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================================
     TECH STACK & INFINITE MARQUEE SECTION
     ========================================================================= -->
<section
    id="skills"
    class="relative mx-auto
           max-w-7xl
           overflow-hidden
           px-4 py-24
           sm:px-6
           lg:px-8"
>

    <!-- Header -->
    <div class="mx-auto mb-12 max-w-3xl text-center">

        <div
            class="mb-3 inline-flex
                   items-center gap-2
                   rounded-full
                   border border-purple-500/25
                   bg-purple-500/10
                   px-3 py-1
                   font-mono text-xs
                   font-medium
                   text-purple-400"
        >

            <i
                data-lucide="cpu"
                class="h-3.5 w-3.5"
            ></i>

            <span>
                Skills & Arsenal
            </span>

        </div>


        <h2
            class="text-3xl
                   font-extrabold
                   tracking-tight
                   text-white
                   sm:text-4xl"
        >

            My Modern

            <span class="gradient-text-purple">
                Technology Stack
            </span>

        </h2>


        <p
            class="mt-4
                   text-base
                   text-slate-400"
        >
            A versatile toolkit honed for building production-grade web applications.
        </p>

    </div>


    <!-- Infinite Marquee -->
    <div class="mb-14">

        <div class="marquee-container py-3">

            <div
                class="marquee-track"
                id="marquee-track-1"
            >
                <!-- Populated by JavaScript -->
            </div>

        </div>

    </div>


    <!-- Skill Filters -->
    <div
        id="skill-filter-tabs"
        class="mb-10 flex
               flex-wrap
               items-center
               justify-center
               gap-2"
    >

        <button
            class="skill-tab active
                   rounded-xl
                   bg-gradient-to-r
                   from-cyan-500
                   to-blue-600
                   px-4 py-2
                   text-xs
                   font-medium
                   text-white
                   shadow-md
                   shadow-cyan-500/20
                   transition-all
                   sm:text-sm"
            data-category="all"
        >
            All Skills
        </button>


        <button
            class="skill-tab
                   rounded-xl
                   border border-white/10
                   bg-slate-900/80
                   px-4 py-2
                   text-xs
                   font-medium
                   text-slate-400
                   transition-all
                   hover:text-white
                   sm:text-sm"
            data-category="backend"
        >
            Backend & Core
        </button>


        <button
            class="skill-tab
                   rounded-xl
                   border border-white/10
                   bg-slate-900/80
                   px-4 py-2
                   text-xs
                   font-medium
                   text-slate-400
                   transition-all
                   hover:text-white
                   sm:text-sm"
            data-category="database"
        >
            Databases & ORM
        </button>


        <button
            class="skill-tab
                   rounded-xl
                   border border-white/10
                   bg-slate-900/80
                   px-4 py-2
                   text-xs
                   font-medium
                   text-slate-400
                   transition-all
                   hover:text-white
                   sm:text-sm"
            data-category="frontend"
        >
            Frontend & UI
        </button>


        <button
            class="skill-tab
                   rounded-xl
                   border border-white/10
                   bg-slate-900/80
                   px-4 py-2
                   text-xs
                   font-medium
                   text-slate-400
                   transition-all
                   hover:text-white
                   sm:text-sm"
            data-category="tools"
        >
            DevOps & Tools
        </button>

    </div>


    <!-- Skills Grid -->
    <div
        id="skills-grid"
        class="grid
               grid-cols-2
               gap-3.5
               sm:grid-cols-3
               md:grid-cols-4
               lg:grid-cols-5"
    >
        <!-- Injected dynamically by JS -->
    </div>

</section>
<!-- =========================================================================
     ABOUT SECTION
     ========================================================================= -->
<section
    id="about"
    class="about-showcase relative mx-auto
           max-w-6xl
           px-4 py-24
           sm:px-6
           lg:px-8"
>

    <!-- Header -->
    <div class="mb-12 max-w-3xl">

        <div
            class="about-badge mb-4 inline-flex
                   items-center gap-2
                   font-mono text-xs
                   text-cyan-400"
        >

            <i
                data-lucide="user-round"
                class="h-4 w-4"
            ></i>

            ABOUT ME

        </div>


        <h2
            class="about-title text-3xl font-bold
                   leading-tight
                   tracking-tight
                   text-white
                   sm:text-4xl
                   lg:text-5xl"
        >

            I build web applications

            <span class="gradient-text-cyan">
                that actually work.
            </span>

        </h2>


        <p
            class="about-copy mt-5
                   max-w-2xl
                   text-base
                   leading-relaxed
                   text-slate-400
                   sm:text-lg"
        >

            I'm a BCA developer focused on Python, Django and backend
            development. I enjoy turning ideas into practical web
            applications with clean architecture, reliable databases
            and modern interfaces.

        </p>

    </div>


    <!-- Main About Cards -->
    <div class="grid gap-6 lg:grid-cols-5">

        <!-- Introduction -->
        <div
            class="about-panel about-panel-main rounded-2xl
                   border border-white/[0.08]
                   bg-white/[0.025]
                   p-6
                   transition-colors
                   hover:border-cyan-400/20
                   sm:p-8
                   lg:col-span-3"
        >

            <div
                class="mb-8 flex
                       items-center
                       justify-between"
            >

                <div>

                    <p
                        class="mb-1
                               font-mono
                               text-xs
                               text-slate-500"
                    >
                        CURRENT FOCUS
                    </p>

                    <h3
                        class="text-xl
                               font-semibold
                               text-white"
                    >
                        Python & Django Development
                    </h3>

                </div>


                <div
                    class="flex h-10 w-10
                           items-center
                           justify-center
                           rounded-xl
                           border border-cyan-400/20
                           bg-cyan-400/10
                           text-cyan-400"
                >

                    <i
                        data-lucide="code-2"
                        class="h-5 w-5"
                    ></i>

                </div>

            </div>


            <p
                class="text-sm
                       leading-relaxed
                       text-slate-300
                       sm:text-base"
            >
                My main focus is backend development with Python and Django,
                building authentication systems, CRUD applications, REST APIs
                and database-driven platforms.
            </p>


            <p
                class="mt-4
                       text-sm
                       leading-relaxed
                       text-slate-400"
            >
                I also work with HTML, CSS, Bootstrap, Tailwind CSS, JavaScript,
                MySQL and Git to create complete full-stack applications.
            </p>


            <!-- Stack -->
            <div class="mt-7 flex flex-wrap gap-2">

                <?php foreach (array_slice($homepageSkills, 0, 9) as $tech): ?>
                    <span class="tech-pill"><?= htmlspecialchars($tech['name']) ?></span>
                <?php endforeach; ?>

            </div>

        </div>


        <!-- Quick Info -->
        <div
            class="about-panel about-panel-side rounded-2xl
                   border border-white/[0.08]
                   bg-white/[0.025]
                   p-6
                   sm:p-8
                   lg:col-span-2"
        >

            <p
                class="mb-6
                       font-mono
                       text-xs
                       text-slate-500"
            >
                QUICK INFO
            </p>


            <div class="space-y-6">

                <!-- Specialization -->
                <div class="flex items-start gap-4">

                    <div
                        class="flex h-9 w-9
                               shrink-0
                               items-center
                               justify-center
                               rounded-lg
                               border border-purple-400/20
                               bg-purple-400/10
                               text-purple-400"
                    >

                        <i
                            data-lucide="layers-3"
                            class="h-4 w-4"
                        ></i>

                    </div>


                    <div>

                        <p class="text-xs text-slate-500">
                            SPECIALIZATION
                        </p>

                        <p class="mt-1 text-sm text-white">
                            Backend & Full-Stack Web
                        </p>

                    </div>

                </div>


                <!-- Databases -->
                <div class="flex items-start gap-4">

                    <div
                        class="flex h-9 w-9
                               shrink-0
                               items-center
                               justify-center
                               rounded-lg
                               border border-emerald-400/20
                               bg-emerald-400/10
                               text-emerald-400"
                    >

                        <i
                            data-lucide="database"
                            class="h-4 w-4"
                        ></i>

                    </div>


                    <div>

                        <p class="text-xs text-slate-500">
                            DATABASES
                        </p>

                        <p class="mt-1 text-sm text-white">
                            MySQL · SQLite · PostgreSQL
                        </p>

                    </div>

                </div>


                <!-- Location -->
                <div class="flex items-start gap-4">

                    <div
                        class="flex h-9 w-9
                               shrink-0
                               items-center
                               justify-center
                               rounded-lg
                               border border-cyan-400/20
                               bg-cyan-400/10
                               text-cyan-400"
                    >

                        <i
                            data-lucide="map-pin"
                            class="h-4 w-4"
                        ></i>

                    </div>


                    <div>

                        <p class="text-xs text-slate-500">
                            BASED IN
                        </p>

                        <p class="mt-1 text-sm text-white">
                            Punjab, India
                        </p>

                    </div>

                </div>


                <!-- Availability -->
                <div
                    class="border-t
                           border-white/[0.07]
                           pt-5"
                >

                    <div
                        class="flex
                               items-center gap-2
                               text-sm
                               text-emerald-400"
                    >

                        <span
                            class="relative flex
                                   h-2 w-2"
                        >

                            <span
                                class="absolute
                                       inline-flex
                                       h-full w-full
                                       animate-ping
                                       rounded-full
                                       bg-emerald-400
                                       opacity-75"
                            ></span>

                            <span
                                class="relative
                                       inline-flex
                                       h-2 w-2
                                       rounded-full
                                       bg-emerald-400"
                            ></span>

                        </span>

                        Open to opportunities

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Focus Areas -->
    <div class="mt-4 grid gap-4 md:grid-cols-3">

        <!-- Backend -->
        <div
            class="about-focus-card group rounded-2xl
                   border border-white/[0.07]
                   bg-white/[0.02]
                   p-6
                   transition-all
                   hover:border-cyan-400/20
                   hover:bg-white/[0.04]"
        >

            <div
                class="mb-5 flex h-10 w-10
                       items-center
                       justify-center
                       rounded-xl
                       border border-cyan-400/20
                       bg-cyan-400/10
                       text-cyan-400"
            >

                <i
                    data-lucide="server"
                    class="h-5 w-5"
                ></i>

            </div>

            <h3
                class="text-base
                       font-semibold
                       text-white"
            >
                Backend
            </h3>

            <p
                class="mt-2
                       text-sm
                       leading-relaxed
                       text-slate-400"
            >
                Django applications, authentication, APIs and business logic.
            </p>

        </div>


        <!-- Database -->
        <div
            class="about-focus-card group rounded-2xl
                   border border-white/[0.07]
                   bg-white/[0.02]
                   p-6
                   transition-all
                   hover:border-purple-400/20
                   hover:bg-white/[0.04]"
        >

            <div
                class="mb-5 flex h-10 w-10
                       items-center
                       justify-center
                       rounded-xl
                       border border-purple-400/20
                       bg-purple-400/10
                       text-purple-400"
            >

                <i
                    data-lucide="database"
                    class="h-5 w-5"
                ></i>

            </div>

            <h3
                class="text-base
                       font-semibold
                       text-white"
            >
                Databases
            </h3>

            <p
                class="mt-2
                       text-sm
                       leading-relaxed
                       text-slate-400"
            >
                Relational database design, ORM queries and data management.
            </p>

        </div>


        <!-- Frontend -->
        <div
            class="about-focus-card group rounded-2xl
                   border border-white/[0.07]
                   bg-white/[0.02]
                   p-6
                   transition-all
                   hover:border-pink-400/20
                   hover:bg-white/[0.04]"
        >

            <div
                class="mb-5 flex h-10 w-10
                       items-center
                       justify-center
                       rounded-xl
                       border border-pink-400/20
                       bg-pink-400/10
                       text-pink-400"
            >

                <i
                    data-lucide="layout-template"
                    class="h-5 w-5"
                ></i>

            </div>

            <h3
                class="text-base
                       font-semibold
                       text-white"
            >
                Frontend
            </h3>

            <p
                class="mt-2
                       text-sm
                       leading-relaxed
                       text-slate-400"
            >
                Responsive interfaces using HTML, CSS, Bootstrap and Tailwind.
            </p>

        </div>

    </div>

</section>




<!-- =========================================================================
     PROFILE IMAGE SLIDER
     ========================================================================= -->
<script>

    const profileImages = [
        "images/shubh/shubh1.jpeg",
        "images/shubh/shubh2.jpeg",
        "images/shubh/shubh3.jpeg",
        "images/shubh/shubh4.jpeg"
    ];

    const profileSlider =
        document.getElementById("profileSlider");

    let currentImage = 0;


    if (profileSlider && profileImages.length > 1) {

        setInterval(() => {

            /* Fade out */
            profileSlider.classList.add("opacity-0");


            setTimeout(() => {

                currentImage =
                    (currentImage + 1) %
                    profileImages.length;

                profileSlider.src =
                    profileImages[currentImage];


                /* Fade in */
                profileSlider.classList.remove("opacity-0");

            }, 400);

        }, 3000);

    }

</script>


<?php
include __DIR__ . '/includes/footer.php';
?>
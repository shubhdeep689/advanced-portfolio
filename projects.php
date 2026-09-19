
<?php

require_once __DIR__ . '/includes/db.php';

$pageTitle = "Shubhdeep | Python & Django Developer";

/*
|--------------------------------------------------------------------------
| Fetch featured projects from database
|--------------------------------------------------------------------------
*/

$projects = [];

$result = $conn->query("
    SELECT
        id,
        title,
        description,
        image,
        technologies,
        github_url,
        live_url,
        featured,
        display_order,
        created_at
    FROM projects
    ORDER BY display_order ASC, created_at DESC
");

if ($result) {

    while ($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }

}

include __DIR__ . '/includes/header.php';

?>

<!-- =========================================================================
     FEATURED PROJECTS
     Database Driven + 3D Cards + Existing Theme
     ========================================================================= -->

<section
    id="projects"
    class="relative py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto"
>

    <!-- Section Header -->

    <div class="text-center max-w-3xl mx-auto mb-16">

        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-500/25 text-cyan-400 text-xs font-mono font-medium mb-3">

            <i data-lucide="folder-git-2" class="w-3.5 h-3.5"></i>

            <span>Featured Portfolio</span>

        </div>

        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">

            Featured
            <span class="gradient-text-cyan">
                Software Projects
            </span>

        </h2>

        <p class="text-slate-400 mt-4 text-base leading-relaxed">

            Real applications with clean codebases, working database
            architectures, and thoughtful user flows.

            <br class="hidden sm:inline">

            Click any card to explore full architecture details.

        </p>

    </div>


    <!-- =====================================================================
         PROJECT CARDS
         ===================================================================== -->

    <div
        class="grid grid-cols-1 md:grid-cols-2 gap-8"
        id="projects-container"
        data-server-rendered="true"
    >

        <?php if (!empty($projects)): ?>

            <?php foreach ($projects as $project): ?>

                <?php

                /*
                 * Convert comma-separated technologies into an array.
                 */
                $technologies = array_filter(
                    array_map(
                        'trim',
                        explode(',', $project['technologies'] ?? '')
                    )
                );

                ?>

                <article
                    class="project-card group relative overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60 backdrop-blur-xl transition-all duration-300 hover:border-cyan-400/30"
                    data-project-id="<?= (int)$project['id'] ?>"
                >

                    <!-- PROJECT IMAGE -->

                    <?php if (!empty($project['image'])): ?>

                        <div class="relative h-56 overflow-hidden">

                            <img
                                src="<?= htmlspecialchars($project['image']) ?>"
                                alt="<?= htmlspecialchars($project['title']) ?>"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >

                            <!-- Image Overlay -->

                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>

                        </div>

                    <?php endif; ?>


                    <!-- CARD CONTENT -->

                    <div class="p-6">


                        <!-- Small Project Label -->

                        <div class="mb-3 flex items-center justify-between">

                            <span class="font-mono text-xs uppercase tracking-widest text-cyan-400">
                                Project
                            </span>

                            <span class="text-xs text-slate-500">
                                #<?= (int)$project['display_order'] ?>
                            </span>

                        </div>


                        <!-- TITLE -->

                        <h3 class="text-2xl font-bold text-white">

                            <?= htmlspecialchars($project['title']) ?>

                        </h3>


                        <!-- SHORT DESCRIPTION -->

                        <?php if (!empty($project['description'])): ?>

                            <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-slate-400">

                                <?= htmlspecialchars($project['description']) ?>

                            </p>

                        <?php endif; ?>


                        <!-- TECHNOLOGIES -->

                        <?php if (!empty($technologies)): ?>

                            <div class="mt-5 flex flex-wrap gap-2">

                                <?php foreach (array_slice($technologies, 0, 4) as $technology): ?>

                                    <span class="rounded-full border border-cyan-400/10 bg-cyan-400/5 px-2.5 py-1 text-xs text-cyan-300">

                                        <?= htmlspecialchars($technology) ?>

                                    </span>

                                <?php endforeach; ?>


                                <?php if (count($technologies) > 4): ?>

                                    <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-slate-500">

                                        +<?= count($technologies) - 4 ?>

                                    </span>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>


                        <!-- ACTIONS -->

                        <div class="mt-6 flex items-center gap-3">

                            <!-- View Details -->

                            <button
                                type="button"
                                class="project-details-btn inline-flex items-center gap-2 rounded-xl bg-cyan-400 px-4 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300"
                                data-project-id="<?= (int)$project['id'] ?>"
                            >

                                <i data-lucide="eye" class="h-4 w-4"></i>

                                View Details

                            </button>


                            <!-- GitHub -->

                            <?php if (!empty($project['github_url'])): ?>

                                <a
                                    href="<?= htmlspecialchars($project['github_url']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 transition hover:bg-white/5"
                                >

                                    <i data-lucide="github" class="h-4 w-4"></i>

                                    GitHub

                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>


        <?php else: ?>

            <!-- EMPTY STATE -->

            <div class="col-span-full py-16 text-center">

                <div class="text-4xl">
                    📁
                </div>

                <h3 class="mt-4 text-xl font-semibold text-white">
                    Projects coming soon
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    New projects will appear here soon.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>

<script>
    window.DATABASE_PROJECTS = <?= json_encode(
        $projects,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    ) ?>;
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>


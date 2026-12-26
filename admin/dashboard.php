<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../fun/includes/game-store.php';

function getCount($conn, $table)
{
    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");

    if (!$result) {
        return 0;
    }

    $row = $result->fetch_assoc();

    return (int) $row['total'];
}

$projectsCount = getCount($conn, 'projects');
$skillsCount = getCount($conn, 'skills');
$offeringsCount = getCount($conn, 'offerings');
$funGamesCountResult = $conn->query('SELECT COUNT(*) AS total FROM fun_games');
if (!$funGamesCountResult) {
    throw new RuntimeException('Could not count Fun Space games: ' . $conn->error);
}
$funGamesCount = (int) $funGamesCountResult->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard | Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="flex min-h-screen">

    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

    <!-- MAIN -->

    <main class="flex-1 p-5 md:p-8">

        <!-- HEADER -->

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">
                    Admin Panel
                </p>

                <h2 class="mt-2 text-3xl font-bold">
                    Dashboard
                </h2>

                <p class="mt-2 text-sm text-slate-400">
                    Manage your portfolio content from one place.
                </p>

            </div>

            <div class="flex items-center gap-3">

                <a
                    href="../"
                    target="_blank"
                    class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white"
                >
                    View Website
                </a>

                <a
                    href="logout.php"
                    class="rounded-xl bg-red-500/10 px-4 py-2.5 text-sm text-red-400 transition hover:bg-red-500/20"
                >
                    Logout
                </a>

            </div>

        </div>


        <!-- STATS -->

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-5">

            <!-- PROJECTS -->

            <a
                href="projects/"
                class="group rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:-translate-y-1 hover:border-cyan-400/30 hover:bg-white/[0.05]"
            >

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-400/10 text-cyan-400">
                        📁
                    </div>

                    <span class="text-xs text-slate-600">
                        01
                    </span>

                </div>

                <p class="mt-6 text-sm text-slate-400">
                    Projects
                </p>

                <h3 class="mt-1 text-3xl font-bold">
                    <?= $projectsCount ?>
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Manage portfolio projects
                </p>

            </a>

            <!-- SKILLS -->

            <a
                href="skills/"
                class="group rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:-translate-y-1 hover:border-purple-400/30 hover:bg-white/[0.05]"
            >

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-400/10 text-purple-400">
                        ⚡
                    </div>

                    <span class="text-xs text-slate-600">
                        02
                    </span>

                </div>

                <p class="mt-6 text-sm text-slate-400">
                    Skills
                </p>

                <h3 class="mt-1 text-3xl font-bold">
                    <?= $skillsCount ?>
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Manage technical skills
                </p>

            </a>


            <!-- OFFERINGS -->

            <a
                href="offerings/"
                class="group rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:-translate-y-1 hover:border-emerald-400/30 hover:bg-white/[0.05]"
            >

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-400/10 text-emerald-400">
                        ✦
                    </div>

                    <span class="text-xs text-slate-600">
                        03
                    </span>

                </div>

                <p class="mt-6 text-sm text-slate-400">
                    Offerings
                </p>

                <h3 class="mt-1 text-3xl font-bold">
                    <?= $offeringsCount ?>
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Manage your services
                </p>

            </a>


            <!-- WEBSITE -->

            <a
                href="../"
                target="_blank"
                class="group rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:-translate-y-1 hover:border-blue-400/30 hover:bg-white/[0.05]"
            >

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-400/10 text-blue-400">
                        ↗
                    </div>

                    <span class="text-xs text-slate-600">
                        04
                    </span>

                </div>

                <p class="mt-6 text-sm text-slate-400">
                    Website
                </p>

                <h3 class="mt-1 text-xl font-bold">
                    Live Preview
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Open your portfolio
                </p>

            </a>

            <a
                href="fun-games/"
                class="group rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:-translate-y-1 hover:border-fuchsia-400/30 hover:bg-white/[0.05]"
            >
                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-fuchsia-400/10 text-fuchsia-300">🎮</div>
                    <span class="text-xs text-slate-600">05</span>
                </div>
                <p class="mt-6 text-sm text-slate-400">Fun Space Games</p>
                <h3 class="mt-1 text-3xl font-bold"><?= $funGamesCount ?></h3>
                <p class="mt-2 text-xs text-slate-500">Add, edit, feature, or remove games</p>
            </a>

        </div>


        <!-- QUICK ACTIONS -->

        <section class="mt-8">

            <div class="mb-4">

                <h3 class="text-lg font-semibold">
                    Quick Actions
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Quickly manage your portfolio content.
                </p>

            </div>


            <div class="grid gap-4 md:grid-cols-3">

                <a
                    href="projects/add.php"
                    class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition hover:border-cyan-400/30 hover:bg-cyan-400/5"
                >

                    <p class="font-semibold">
                        + Add Project
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Add a new project to your portfolio.
                    </p>

                </a>


                <a
                    href="skills/add.php"
                    class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition hover:border-purple-400/30 hover:bg-purple-400/5"
                >

                    <p class="font-semibold">
                        + Add Skill
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Add a new technology or skill.
                    </p>

                </a>


                <a
                    href="offerings/add.php"
                    class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition hover:border-emerald-400/30 hover:bg-emerald-400/5"
                >

                    <p class="font-semibold">
                        + Add Offering
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Add a new service you provide.
                    </p>

                </a>

                <a
                    href="fun-games/add.php"
                    class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition hover:border-fuchsia-400/30 hover:bg-fuchsia-400/5"
                >
                    <p class="font-semibold">+ Add Fun Space Game</p>
                    <p class="mt-2 text-xs text-slate-500">List a game and choose its home page highlights.</p>
                </a>

            </div>

        </section>


        <!-- SYSTEM STATUS -->

        <section class="mt-8 rounded-2xl border border-white/10 bg-white/[0.03] p-6">

            <div class="flex items-center justify-between">

                <div>

                    <h3 class="font-semibold">
                        System Status
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Portfolio administration system
                    </p>

                </div>

                <span class="flex items-center gap-2 text-xs text-emerald-400">

                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>

                    Online

                </span>

            </div>

        </section>

    </main>

</div>

</body>
</html>
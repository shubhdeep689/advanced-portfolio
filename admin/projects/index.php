<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$result = $conn->query("
    SELECT *
    FROM projects
    ORDER BY display_order ASC, created_at DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Projects | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="min-h-screen p-5 md:p-8">

    <!-- HEADER -->

    <div class="mx-auto max-w-7xl">

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">
                    Portfolio Admin
                </p>

                <h1 class="mt-2 text-3xl font-bold">
                    Projects
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Manage the projects displayed on your portfolio.
                </p>

            </div>

            <div class="flex gap-3">

                <a
                    href="../dashboard.php"
                    class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5"
                >
                    Dashboard
                </a>

                <a
                    href="add.php"
                    class="rounded-xl bg-cyan-400 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-300"
                >
                    + Add Project
                </a>

            </div>

        </div>


        <!-- PROJECT TABLE -->

        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="border-b border-white/10 bg-white/[0.03]">

                        <tr>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Project
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Technologies
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Featured
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/5">

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($project = $result->fetch_assoc()): ?>

                            <tr class="transition hover:bg-white/[0.02]">

                                <td class="px-6 py-5">

                                    <div class="font-semibold">
                                        <?= htmlspecialchars($project['title']) ?>
                                    </div>

                                    <div class="mt-1 max-w-md truncate text-xs text-slate-500">
                                        <?= htmlspecialchars($project['description'] ?? '') ?>
                                    </div>

                                </td>


                                <td class="px-6 py-5">

                                    <div class="max-w-xs text-sm text-slate-400">
                                        <?= htmlspecialchars($project['technologies'] ?? '') ?>
                                    </div>

                                </td>


                                <td class="px-6 py-5">

                                    <?php if ($project['featured']): ?>

                                        <span class="rounded-full bg-emerald-400/10 px-3 py-1 text-xs text-emerald-400">
                                            Featured
                                        </span>

                                    <?php else: ?>

                                        <span class="rounded-full bg-slate-400/10 px-3 py-1 text-xs text-slate-500">
                                            No
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5">

                                    <div class="flex gap-2">

                                        <a
                                            href="edit.php?id=<?= (int)$project['id'] ?>"
                                            class="rounded-lg border border-white/10 px-3 py-2 text-xs text-slate-300 hover:bg-white/5"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= (int)$project['id'] ?>"
                                            onclick="return confirm('Delete this project?');"
                                            class="rounded-lg border border-red-400/20 px-3 py-2 text-xs text-red-400 hover:bg-red-400/10"
                                        >
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="4"
                                class="px-6 py-16 text-center"
                            >

                                <div class="text-4xl">
                                    📁
                                </div>

                                <h3 class="mt-4 font-semibold">
                                    No projects yet
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Add your first project to your portfolio.
                                </p>

                                <a
                                    href="add.php"
                                    class="mt-5 inline-block rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950"
                                >
                                    Add First Project
                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>
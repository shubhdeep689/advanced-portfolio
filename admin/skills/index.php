<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$result = $conn->query("
    SELECT *
    FROM skills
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

    <title>Skills | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="min-h-screen p-5 md:p-8">

    <div class="mx-auto max-w-7xl">

        <!-- HEADER -->

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="font-mono text-xs uppercase tracking-[0.2em] text-purple-400">
                    Portfolio Admin
                </p>

                <h1 class="mt-2 text-3xl font-bold">
                    Skills
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Manage the technologies and skills displayed on your portfolio.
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
                    class="rounded-xl bg-purple-400 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-purple-300"
                >
                    + Add Skill
                </a>

            </div>

        </div>


        <!-- TABLE -->

        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="border-b border-white/10 bg-white/[0.03]">

                        <tr>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Skill
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Category
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Level
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Icon
                            </th>

                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-slate-500">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/5">

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($skill = $result->fetch_assoc()): ?>

                            <tr class="transition hover:bg-white/[0.02]">

                                <td class="px-6 py-5">

                                    <div class="font-semibold">
                                        <?= htmlspecialchars($skill['name']) ?>
                                    </div>

                                    <?php if (!empty($skill['description'])): ?>

                                        <div class="mt-1 max-w-md truncate text-xs text-slate-500">
                                            <?= htmlspecialchars($skill['description']) ?>
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5">

                                    <?php if (!empty($skill['category'])): ?>

                                        <div class="flex flex-wrap gap-2">
                                            <?php foreach (explode(',', (string)$skill['category']) as $categoryItem): ?>
                                                <?php $categoryValue = strtolower(trim($categoryItem)); ?>
                                                <?php if ($categoryValue === '') continue; ?>
                                                <span class="rounded-full bg-purple-400/10 px-3 py-1 text-[10px] uppercase tracking-wide text-purple-300">
                                                    <?= htmlspecialchars($categoryValue) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>

                                    <?php else: ?>

                                        <span class="text-xs text-slate-600">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="px-6 py-5">

                                    <span class="text-sm text-cyan-300">
                                        <?= (int)($skill['level'] ?? 0) ?>%
                                    </span>

                                </td>


                                <td class="px-6 py-5">

                                    <span class="text-sm text-slate-400">
                                        <?= htmlspecialchars($skill['icon'] ?? '—') ?>
                                    </span>

                                </td>


                                <td class="px-6 py-5">

                                    <div class="flex gap-2">

                                        <a
                                            href="edit.php?id=<?= (int)$skill['id'] ?>"
                                            class="rounded-lg border border-white/10 px-3 py-2 text-xs text-slate-300 hover:bg-white/5"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= (int)$skill['id'] ?>"
                                            onclick="return confirm('Delete this skill?');"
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
                                    ⚡
                                </div>

                                <h3 class="mt-4 font-semibold">
                                    No skills yet
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Add your first technical skill.
                                </p>

                                <a
                                    href="add.php"
                                    class="mt-5 inline-block rounded-xl bg-purple-400 px-5 py-3 text-sm font-semibold text-slate-950"
                                >
                                    Add First Skill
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
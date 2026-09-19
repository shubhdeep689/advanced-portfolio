<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$result = $conn->query("
    SELECT *
    FROM achievements
    ORDER BY display_order ASC, created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Achievements | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="flex min-h-screen">

    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <main class="flex-1 p-6 lg:p-10">

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <p class="text-sm font-medium text-cyan-400">
                    Portfolio Management
                </p>

                <h1 class="mt-1 text-3xl font-bold">
                    Achievements
                </h1>

                <p class="mt-2 text-slate-400">
                    Manage certificates, awards, milestones and achievements.
                </p>

            </div>

            <a
                href="add.php"
                class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 font-semibold transition hover:scale-[1.02]"
            >
                + Add Achievement
            </a>

        </div>


        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="border-b border-white/10 bg-white/[0.03]">

                        <tr>

                            <th class="px-6 py-4 text-sm text-slate-300">
                                Achievement
                            </th>

                            <th class="px-6 py-4 text-sm text-slate-300">
                                Organization
                            </th>

                            <th class="px-6 py-4 text-sm text-slate-300">
                                Type
                            </th>

                            <th class="px-6 py-4 text-sm text-slate-300">
                                Date
                            </th>

                            <th class="px-6 py-4 text-right text-sm text-slate-300">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-white/10">

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($achievement = $result->fetch_assoc()): ?>

                            <tr class="transition hover:bg-white/[0.03]">

                                <td class="px-6 py-5">

                                    <div class="font-semibold">
                                        <?= htmlspecialchars($achievement['title']) ?>
                                    </div>

                                    <?php if (!empty($achievement['description'])): ?>

                                        <div class="mt-1 max-w-md text-sm text-slate-500">
                                            <?= htmlspecialchars($achievement['description']) ?>
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5 text-slate-300">

                                    <?= !empty($achievement['organization'])
                                        ? htmlspecialchars($achievement['organization'])
                                        : '—'
                                    ?>

                                </td>


                                <td class="px-6 py-5">

                                    <?php if (!empty($achievement['achievement_type'])): ?>

                                        <span class="rounded-full bg-cyan-500/10 px-3 py-1 text-xs text-cyan-300">
                                            <?= htmlspecialchars($achievement['achievement_type']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="text-slate-500">—</span>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5 text-slate-400">

                                    <?= !empty($achievement['date_achieved'])
                                        ? htmlspecialchars($achievement['date_achieved'])
                                        : '—'
                                    ?>

                                </td>


                                <td class="px-6 py-5">

                                    <div class="flex justify-end gap-2">

                                        <a
                                            href="edit.php?id=<?= (int) $achievement['id'] ?>"
                                            class="rounded-lg border border-white/10 px-3 py-2 text-sm text-slate-300 hover:bg-white/10 hover:text-white"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= (int) $achievement['id'] ?>"
                                            onclick="return confirm('Delete this achievement?');"
                                            class="rounded-lg border border-red-500/20 px-3 py-2 text-sm text-red-400 hover:bg-red-500/10"
                                        >
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="text-4xl">
                                    🏆
                                </div>

                                <h3 class="mt-4 text-lg font-semibold">
                                    No achievements yet
                                </h3>

                                <p class="mt-2 text-sm text-slate-400">
                                    Add your first achievement.
                                </p>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>
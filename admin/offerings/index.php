<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$result = $conn->query("
    SELECT *
    FROM offerings
    ORDER BY display_order ASC, created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offerings | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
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
                    Offerings
                </h1>

                <p class="mt-2 text-slate-400">
                    Manage the services displayed on your portfolio.
                </p>
            </div>

            <a
                href="add.php"
                class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 font-semibold text-white transition hover:scale-[1.02]"
            >
                + Add Offering
            </a>

        </div>


        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="border-b border-white/10 bg-white/[0.03]">

                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold text-slate-300">
                                Offering
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold text-slate-300">
                                Category
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold text-slate-300">
                                Icon
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold text-slate-300">
                                Order
                            </th>

                            <th class="px-6 py-4 text-right text-sm font-semibold text-slate-300">
                                Actions
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/10">

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($offering = $result->fetch_assoc()): ?>

                            <tr class="transition hover:bg-white/[0.03]">

                                <td class="px-6 py-5">

                                    <div class="font-semibold text-white">
                                        <?= htmlspecialchars($offering['title']) ?>
                                    </div>

                                    <?php if (!empty($offering['description'])): ?>

                                        <div class="mt-1 max-w-md text-sm text-slate-400">
                                            <?= htmlspecialchars($offering['description']) ?>
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5">

                                    <?php if (!empty($offering['category'])): ?>

                                        <span class="rounded-full bg-cyan-500/10 px-3 py-1 text-xs font-medium text-cyan-300">
                                            <?= htmlspecialchars($offering['category']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="text-slate-500">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5">

                                    <?php if (!empty($offering['icon'])): ?>

                                        <code class="rounded-lg bg-black/30 px-3 py-1 text-sm text-slate-300">
                                            <?= htmlspecialchars($offering['icon']) ?>
                                        </code>

                                    <?php else: ?>

                                        <span class="text-slate-500">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td class="px-6 py-5 text-slate-300">
                                    <?= (int) $offering['display_order'] ?>
                                </td>


                                <td class="px-6 py-5">

                                    <div class="flex justify-end gap-2">

                                        <a
                                            href="edit.php?id=<?= (int) $offering['id'] ?>"
                                            class="rounded-lg border border-white/10 px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= (int) $offering['id'] ?>"
                                            onclick="return confirm('Are you sure you want to delete this offering?');"
                                            class="rounded-lg border border-red-500/20 px-3 py-2 text-sm font-medium text-red-400 transition hover:bg-red-500/10"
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
                                    ✦
                                </div>

                                <h3 class="mt-4 text-lg font-semibold">
                                    No offerings yet
                                </h3>

                                <p class="mt-2 text-sm text-slate-400">
                                    Add your first service offering.
                                </p>

                                <a
                                    href="add.php"
                                    class="mt-5 inline-block rounded-xl bg-cyan-500 px-5 py-3 font-semibold text-white"
                                >
                                    Add Offering
                                </a>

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

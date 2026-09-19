<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$result = $conn->query("
    SELECT *
    FROM contact_messages
    ORDER BY is_read ASC, created_at DESC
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

    <title>Contact Messages | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="flex min-h-screen">

    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>


    <main class="flex-1 overflow-x-auto">

        <div class="mx-auto max-w-7xl px-6 py-8 lg:px-10">


            <!-- Header -->

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <p class="mb-2 text-sm font-medium text-cyan-400">
                        Communication
                    </p>

                    <h1 class="text-3xl font-bold tracking-tight">
                        Contact Messages
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Manage messages received through your portfolio contact form.
                    </p>

                </div>

            </div>


            <!-- Messages -->

            <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[900px] text-left">

                        <thead class="border-b border-white/10 bg-white/[0.03]">

                            <tr>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Name
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Email
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Subject
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Date
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-white/10">

                        <?php if ($result && $result->num_rows > 0): ?>

                            <?php while ($message = $result->fetch_assoc()): ?>

                                <tr class="transition hover:bg-white/[0.03]">

                                    <!-- Status -->

                                    <td class="px-6 py-5">

                                        <?php if ((int)$message['is_read'] === 0): ?>

                                            <span class="inline-flex rounded-full bg-cyan-500/10 px-3 py-1 text-xs font-medium text-cyan-300">
                                                Unread
                                            </span>

                                        <?php else: ?>

                                            <span class="inline-flex rounded-full bg-slate-500/10 px-3 py-1 text-xs font-medium text-slate-400">
                                                Read
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- Name -->

                                    <td class="px-6 py-5">

                                        <div class="font-medium text-white">
                                            <?= htmlspecialchars($message['name']) ?>
                                        </div>

                                    </td>


                                    <!-- Email -->

                                    <td class="px-6 py-5">

                                        <a
                                            href="mailto:<?= htmlspecialchars($message['email']) ?>"
                                            class="text-sm text-cyan-400 hover:text-cyan-300"
                                        >
                                            <?= htmlspecialchars($message['email']) ?>
                                        </a>

                                    </td>


                                    <!-- Subject -->

                                    <td class="max-w-xs px-6 py-5">

                                        <div class="truncate text-sm text-slate-300">

                                            <?= htmlspecialchars(
                                                $message['subject'] ?: 'No subject'
                                            ) ?>

                                        </div>

                                    </td>


                                    <!-- Date -->

                                    <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-400">

                                        <?= date(
                                            'd M Y, h:i A',
                                            strtotime($message['created_at'])
                                        ) ?>

                                    </td>


                                    <!-- Actions -->

                                    <td class="px-6 py-5">

                                        <div class="flex justify-end gap-2">

                                            <a
                                                href="view.php?id=<?= (int)$message['id'] ?>"
                                                class="rounded-lg border border-white/10 px-3 py-2 text-xs font-medium text-slate-300 transition hover:bg-white/5 hover:text-white"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="delete.php?id=<?= (int)$message['id'] ?>"
                                                onclick="return confirm('Delete this message?');"
                                                class="rounded-lg border border-red-500/20 px-3 py-2 text-xs font-medium text-red-400 transition hover:bg-red-500/10"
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
                                    colspan="6"
                                    class="px-6 py-16 text-center"
                                >

                                    <div class="text-4xl">
                                        ✉
                                    </div>

                                    <h3 class="mt-4 text-lg font-semibold">
                                        No messages yet
                                    </h3>

                                    <p class="mt-2 text-sm text-slate-500">
                                        Contact form submissions will appear here.
                                    </p>

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>
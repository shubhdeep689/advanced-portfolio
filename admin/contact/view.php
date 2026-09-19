<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT *
    FROM contact_messages
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$message = $result->fetch_assoc();

if (!$message) {
    header("Location: index.php");
    exit;
}


/*
 * Mark message as read when opened
 */

if ((int)$message['is_read'] === 0) {

    $update = $conn->prepare("
        UPDATE contact_messages
        SET is_read = 1
        WHERE id = ?
    ");

    $update->bind_param("i", $id);
    $update->execute();

    $message['is_read'] = 1;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>View Message | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="flex min-h-screen">

    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>


    <main class="flex-1">

        <div class="mx-auto max-w-4xl px-6 py-8 lg:px-10">


            <!-- Header -->

            <div class="mb-8">

                <a
                    href="index.php"
                    class="text-sm text-cyan-400 hover:text-cyan-300"
                >
                    ← Back to Messages
                </a>

                <h1 class="mt-4 text-3xl font-bold">
                    Message
                </h1>

            </div>


            <!-- Message Card -->

            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 sm:p-8">


                <!-- Sender -->

                <div class="grid gap-6 border-b border-white/10 pb-6 sm:grid-cols-2">

                    <div>

                        <p class="text-xs uppercase tracking-wider text-slate-500">
                            Name
                        </p>

                        <p class="mt-2 font-medium text-white">
                            <?= htmlspecialchars($message['name']) ?>
                        </p>

                    </div>


                    <div>

                        <p class="text-xs uppercase tracking-wider text-slate-500">
                            Email
                        </p>

                        <a
                            href="mailto:<?= htmlspecialchars($message['email']) ?>"
                            class="mt-2 block text-cyan-400 hover:text-cyan-300"
                        >
                            <?= htmlspecialchars($message['email']) ?>
                        </a>

                    </div>


                    <div>

                        <p class="text-xs uppercase tracking-wider text-slate-500">
                            Subject
                        </p>

                        <p class="mt-2 text-slate-200">
                            <?= htmlspecialchars(
                                $message['subject'] ?: 'No subject'
                            ) ?>
                        </p>

                    </div>


                    <div>

                        <p class="text-xs uppercase tracking-wider text-slate-500">
                            Received
                        </p>

                        <p class="mt-2 text-slate-400">
                            <?= date(
                                'd M Y, h:i A',
                                strtotime($message['created_at'])
                            ) ?>
                        </p>

                    </div>

                </div>


                <!-- Message -->

                <div class="pt-8">

                    <p class="mb-4 text-xs uppercase tracking-wider text-slate-500">
                        Message
                    </p>

                    <div class="whitespace-pre-wrap rounded-xl border border-white/10 bg-black/20 p-5 leading-7 text-slate-300">
                        <?= htmlspecialchars($message['message']) ?>
                    </div>

                </div>


                <!-- Actions -->

                <div class="mt-8 flex flex-wrap gap-3">

                    <a
                        href="mailto:<?= htmlspecialchars($message['email']) ?>?subject=Re: <?= rawurlencode($message['subject']) ?>"
                        class="rounded-xl bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400"
                    >
                        Reply by Email
                    </a>

                    <a
                        href="delete.php?id=<?= (int)$message['id'] ?>"
                        onclick="return confirm('Delete this message?');"
                        class="rounded-xl border border-red-500/20 px-5 py-3 text-sm font-medium text-red-400 transition hover:bg-red-500/10"
                    >
                        Delete
                    </a>

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>
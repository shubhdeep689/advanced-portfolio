<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $organization = trim($_POST['organization'] ?? '');
    $achievement_type = trim($_POST['achievement_type'] ?? '');
    $date_achieved = trim($_POST['date_achieved'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $certificate_url = trim($_POST['certificate_url'] ?? '');
    $display_order = (int) ($_POST['display_order'] ?? 0);

    if ($title === '') {

        $error = 'Achievement title is required.';

    } else {

        $stmt = $conn->prepare("
            INSERT INTO achievements
            (
                title,
                organization,
                achievement_type,
                date_achieved,
                description,
                certificate_url,
                display_order
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssi",
            $title,
            $organization,
            $achievement_type,
            $date_achieved,
            $description,
            $certificate_url,
            $display_order
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $error = 'Failed to add achievement.';
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Achievement | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="flex min-h-screen">

    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <main class="flex-1 p-6 lg:p-10">

        <div class="mx-auto max-w-3xl">

            <a
                href="index.php"
                class="text-sm text-slate-400 hover:text-white"
            >
                ← Back to Achievements
            </a>


            <div class="mt-6">

                <h1 class="text-3xl font-bold">
                    Add Achievement
                </h1>

                <p class="mt-2 text-slate-400">
                    Add a certificate, award, milestone or other achievement.
                </p>

            </div>


            <?php if ($error): ?>

                <div class="mt-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-red-300">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <form
                method="POST"
                class="mt-8 space-y-6 rounded-2xl border border-white/10 bg-white/[0.03] p-6"
            >

                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Achievement Title *
                    </label>

                    <input
                        type="text"
                        name="title"
                        required
                        placeholder="e.g. Web Development Internship"
                        value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                </div>


                <div class="grid gap-6 sm:grid-cols-2">

                    <div>

                        <label class="mb-2 block text-sm text-slate-300">
                            Organization
                        </label>

                        <input
                            type="text"
                            name="organization"
                            placeholder="e.g. Webcom IT"
                            value="<?= htmlspecialchars($_POST['organization'] ?? '') ?>"
                            class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                        >

                    </div>


                    <div>

                        <label class="mb-2 block text-sm text-slate-300">
                            Type
                        </label>

                        <select
                            name="achievement_type"
                            class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 outline-none focus:border-cyan-400"
                        >

                            <option value="">Select type</option>

                            <option value="Certificate">
                                Certificate
                            </option>

                            <option value="Award">
                                Award
                            </option>

                            <option value="Competition">
                                Competition
                            </option>

                            <option value="Hackathon">
                                Hackathon
                            </option>

                            <option value="Milestone">
                                Milestone
                            </option>

                            <option value="Other">
                                Other
                            </option>

                        </select>

                    </div>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Date
                    </label>

                    <input
                        type="text"
                        name="date_achieved"
                        placeholder="September 2026"
                        value="<?= htmlspecialchars($_POST['date_achieved'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="6"
                        placeholder="Describe this achievement..."
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Certificate / Verification URL
                    </label>

                    <input
                        type="url"
                        name="certificate_url"
                        placeholder="https://..."
                        value="<?= htmlspecialchars($_POST['certificate_url'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Display Order
                    </label>

                    <input
                        type="number"
                        name="display_order"
                        value="<?= (int) ($_POST['display_order'] ?? 0) ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                </div>


                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="index.php"
                        class="rounded-xl border border-white/10 px-5 py-3 text-center font-semibold text-slate-300 hover:bg-white/10"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-6 py-3 font-semibold"
                    >
                        Add Achievement
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
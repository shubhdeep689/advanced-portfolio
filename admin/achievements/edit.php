<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM achievements WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$achievement = $result->fetch_assoc();

$stmt->close();

if (!$achievement) {
    header("Location: index.php");
    exit;
}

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
            UPDATE achievements
            SET
                title = ?,
                organization = ?,
                achievement_type = ?,
                date_achieved = ?,
                description = ?,
                certificate_url = ?,
                display_order = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssii",
            $title,
            $organization,
            $achievement_type,
            $date_achieved,
            $description,
            $certificate_url,
            $display_order,
            $id
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $error = 'Failed to update achievement.';
        }

        $stmt->close();
    }

    $achievement['title'] = $title;
    $achievement['organization'] = $organization;
    $achievement['achievement_type'] = $achievement_type;
    $achievement['date_achieved'] = $date_achieved;
    $achievement['description'] = $description;
    $achievement['certificate_url'] = $certificate_url;
    $achievement['display_order'] = $display_order;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Achievement | Admin</title>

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


            <h1 class="mt-6 text-3xl font-bold">
                Edit Achievement
            </h1>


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
                        value="<?= htmlspecialchars($achievement['title']) ?>"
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
                            value="<?= htmlspecialchars($achievement['organization'] ?? '') ?>"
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

                            <?php
                            $types = [
                                'Certificate',
                                'Award',
                                'Competition',
                                'Hackathon',
                                'Milestone',
                                'Other'
                            ];
                            ?>

                            <option value="">Select type</option>

                            <?php foreach ($types as $type): ?>

                                <option
                                    value="<?= htmlspecialchars($type) ?>"
                                    <?= $achievement['achievement_type'] === $type ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($type) ?>
                                </option>

                            <?php endforeach; ?>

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
                        value="<?= htmlspecialchars($achievement['date_achieved'] ?? '') ?>"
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
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    ><?= htmlspecialchars($achievement['description'] ?? '') ?></textarea>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Certificate / Verification URL
                    </label>

                    <input
                        type="url"
                        name="certificate_url"
                        value="<?= htmlspecialchars($achievement['certificate_url'] ?? '') ?>"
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
                        value="<?= (int) $achievement['display_order'] ?>"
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
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
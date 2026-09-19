<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT *
    FROM offerings
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$offering = $result->fetch_assoc();

$stmt->close();

if (!$offering) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? '');
    $display_order = (int) ($_POST['display_order'] ?? 0);

    if ($title === '') {

        $error = 'Offering title is required.';

    } else {

        $stmt = $conn->prepare("
            UPDATE offerings
            SET
                title = ?,
                category = ?,
                description = ?,
                icon = ?,
                display_order = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssii",
            $title,
            $category,
            $description,
            $icon,
            $display_order,
            $id
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $error = 'Failed to update offering.';
        }

        $stmt->close();
    }

    $offering['title'] = $title;
    $offering['category'] = $category;
    $offering['description'] = $description;
    $offering['icon'] = $icon;
    $offering['display_order'] = $display_order;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Offering | Admin</title>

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
                ← Back to Offerings
            </a>

            <div class="mt-6">

                <h1 class="text-3xl font-bold">
                    Edit Offering
                </h1>

                <p class="mt-2 text-slate-400">
                    Update this portfolio service.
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

                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        required
                        value="<?= htmlspecialchars($offering['title']) ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-white outline-none focus:border-cyan-400"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Category
                    </label>

                    <input
                        type="text"
                        name="category"
                        value="<?= htmlspecialchars($offering['category'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-white outline-none focus:border-cyan-400"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="5"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-white outline-none focus:border-cyan-400"
                    ><?= htmlspecialchars($offering['description'] ?? '') ?></textarea>

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Icon or logo URL
                    </label>

                    <input
                        type="text"
                        name="icon"
                        value="<?= htmlspecialchars($offering['icon'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-white outline-none focus:border-cyan-400"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Use a Lucide name or provide an image/logo URL.
                    </p>

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Display Order
                    </label>

                    <input
                        type="number"
                        name="display_order"
                        value="<?= (int) $offering['display_order'] ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-white outline-none focus:border-cyan-400"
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
                        class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-6 py-3 font-semibold text-white"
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

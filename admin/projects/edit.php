<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$message = '';

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$project = null;
$result = $conn->prepare("SELECT * FROM projects WHERE id = ? LIMIT 1");
if ($result) {
    $result->bind_param('i', $id);
    $result->execute();
    $projectResult = $result->get_result();
    if ($projectResult && $projectResult->num_rows > 0) {
        $project = $projectResult->fetch_assoc();
    }
    $result->close();
}

if (!$project) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $github_url = trim($_POST['github_url'] ?? '');
    $live_url = trim($_POST['live_url'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $display_order = (int)($_POST['display_order'] ?? 0);

    if ($title === '') {

        $message = 'Project title is required.';

    } else {

        $stmt = $conn->prepare("
            UPDATE projects
            SET
                title = ?,
                description = ?,
                technologies = ?,
                github_url = ?,
                live_url = ?,
                featured = ?,
                display_order = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "sssssiis",
            $title,
            $description,
            $technologies,
            $github_url,
            $live_url,
            $featured,
            $display_order,
            $id
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $message = 'Failed to update project: ' . $stmt->error;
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
    <title>Edit Project | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="mx-auto max-w-4xl p-5 md:p-8">

    <div class="mb-8">

        <a
            href="index.php"
            class="text-sm text-cyan-400 hover:text-cyan-300"
        >
            ← Back to Projects
        </a>

        <h1 class="mt-5 text-3xl font-bold">
            Edit Project
        </h1>

        <p class="mt-2 text-sm text-slate-400">
            Update the details for this portfolio project.
        </p>

    </div>

    <?php if ($message): ?>

        <div class="mb-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-400">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <form
        method="POST"
        class="space-y-6 rounded-3xl border border-white/10 bg-white/[0.03] p-6 md:p-8"
    >

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Project Title
            </label>
            <input
                type="text"
                name="title"
                value="<?= htmlspecialchars($project['title'] ?? '') ?>"
                required
                placeholder="Library Management System"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Description
            </label>
            <textarea
                name="description"
                rows="5"
                placeholder="Describe your project..."
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"
            ><?= htmlspecialchars($project['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Technologies
            </label>
            <input
                type="text"
                name="technologies"
                value="<?= htmlspecialchars($project['technologies'] ?? '') ?>"
                placeholder="Django, Python, MySQL, Bootstrap"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"
            >
            <p class="mt-2 text-xs text-slate-500">
                Separate technologies with commas.
            </p>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                GitHub URL
            </label>
            <input
                type="url"
                name="github_url"
                value="<?= htmlspecialchars($project['github_url'] ?? '') ?>"
                placeholder="https://github.com/..."
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Live Project URL
            </label>
            <input
                type="url"
                name="live_url"
                value="<?= htmlspecialchars($project['live_url'] ?? '') ?>"
                placeholder="https://..."
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Display Order
            </label>
            <input
                type="number"
                name="display_order"
                value="<?= (int)($project['display_order'] ?? 0) ?>"
                min="0"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"
            >
        </div>

        <label class="flex cursor-pointer items-center gap-3">
            <input
                type="checkbox"
                name="featured"
                value="1"
                <?= !empty($project['featured']) ? 'checked' : '' ?>
                class="h-4 w-4"
            >
            <span class="text-sm text-slate-300">
                Mark this project as featured
            </span>
        </label>

        <div class="flex gap-3 pt-4">

            <a
                href="index.php"
                class="rounded-xl border border-white/10 px-5 py-3 text-sm text-slate-300 hover:bg-white/5"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-300"
            >
                Save Changes
            </button>

        </div>

    </form>

</div>

</body>
</html>

<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

ensureSkillLevelColumn($conn);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $rawCategories = $_POST['categories'] ?? [];
    $icon = trim($_POST['icon'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = (int)($_POST['level'] ?? 80);
    $display_order = (int)($_POST['display_order'] ?? 0);

    if (is_string($rawCategories)) {
        $rawCategories = [$rawCategories];
    }

    $categoryValues = [];
    $allowedCategories = ['backend', 'database', 'frontend', 'tools'];

    foreach ((array)$rawCategories as $category) {
        $normalized = strtolower(trim((string)$category));
        if (in_array($normalized, $allowedCategories, true) && !in_array($normalized, $categoryValues, true)) {
            $categoryValues[] = $normalized;
        }
    }

    $category = implode(',', $categoryValues);

    if ($name === '') {

        $message = 'Skill name is required.';

    } else {

        $level = max(0, min(100, $level));

        $stmt = $conn->prepare("
            INSERT INTO skills
            (
                name,
                category,
                icon,
                description,
                level,
                display_order
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssii",
            $name,
            $category,
            $icon,
            $description,
            $level,
            $display_order
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $message = 'Failed to add skill: ' . $stmt->error;
        }

        $stmt->close();
    }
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

    <title>Add Skill | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="mx-auto max-w-3xl p-5 md:p-8">

    <div class="mb-8">

        <a
            href="index.php"
            class="text-sm text-purple-400 hover:text-purple-300"
        >
            ← Back to Skills
        </a>

        <h1 class="mt-5 text-3xl font-bold">
            Add Skill
        </h1>

        <p class="mt-2 text-sm text-slate-400">
            Add a technology or skill to your portfolio.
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

        <!-- NAME -->

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-300">
                Skill Name
            </label>

            <input
                type="text"
                name="name"
                required
                placeholder="Python"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

        </div>


        <!-- CATEGORY -->

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-300">
                Categories
            </label>

            <div class="grid gap-3 rounded-xl border border-white/10 bg-slate-900 p-4 sm:grid-cols-2">

                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" name="categories[]" value="backend" class="h-4 w-4 rounded border-white/10 bg-slate-800 text-purple-400 focus:ring-purple-400">
                    Backend & Core
                </label>

                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" name="categories[]" value="database" class="h-4 w-4 rounded border-white/10 bg-slate-800 text-purple-400 focus:ring-purple-400">
                    Database & ORM
                </label>

                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" name="categories[]" value="frontend" class="h-4 w-4 rounded border-white/10 bg-slate-800 text-purple-400 focus:ring-purple-400">
                    Frontend & UI
                </label>

                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" name="categories[]" value="tools" class="h-4 w-4 rounded border-white/10 bg-slate-800 text-purple-400 focus:ring-purple-400">
                    DevOps & Tools
                </label>

            </div>

            <p class="mt-2 text-xs text-slate-500">
                Select one or more categories for this skill.
            </p>

        </div>


        <!-- LEVEL -->

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-300">
                Skill Level (%)
            </label>

            <input
                type="number"
                name="level"
                min="0"
                max="100"
                value="85"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

        </div>


        <!-- ICON -->

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-300">
                Icon or logo URL
            </label>

            <input
                type="text"
                name="icon"
                placeholder="python or https://example.com/logo.png"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

            <p class="mt-2 text-xs text-slate-500">
                Use a Lucide icon name or a custom image/logo URL.
            </p>

        </div>


        <!-- DESCRIPTION -->

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-300">
                Description
            </label>

            <textarea
                name="description"
                rows="4"
                placeholder="Backend development with Python..."
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            ></textarea>

        </div>


        <!-- ORDER -->

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-300">
                Display Order
            </label>

            <input
                type="number"
                name="display_order"
                value="0"
                min="0"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

        </div>


        <!-- BUTTONS -->

        <div class="flex gap-3 pt-4">

            <a
                href="index.php"
                class="rounded-xl border border-white/10 px-5 py-3 text-sm text-slate-300 hover:bg-white/5"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="rounded-xl bg-purple-400 px-6 py-3 text-sm font-semibold text-slate-950 hover:bg-purple-300"
            >
                Add Skill
            </button>

        </div>

    </form>

</div>

</body>
</html>
<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

ensureSkillLevelColumn($conn);

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$skill = $result->fetch_assoc();

$stmt->close();

if (!$skill) {
    header("Location: index.php");
    exit;
}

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
            UPDATE skills
            SET
                name = ?,
                category = ?,
                icon = ?,
                description = ?,
                level = ?,
                display_order = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssiii",
            $name,
            $category,
            $icon,
            $description,
            $level,
            $display_order,
            $id
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $message = 'Failed to update skill: ' . $stmt->error;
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

    <title>Edit Skill | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="mx-auto max-w-3xl p-5 md:p-8">

    <div class="mb-8">

        <a
            href="index.php"
            class="text-sm text-purple-400"
        >
            ← Back to Skills
        </a>

        <h1 class="mt-5 text-3xl font-bold">
            Edit Skill
        </h1>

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

            <label class="mb-2 block text-sm text-slate-300">
                Skill Name
            </label>

            <input
                type="text"
                name="name"
                required
                value="<?= htmlspecialchars($skill['name']) ?>"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

        </div>


        <div>

            <label class="mb-2 block text-sm text-slate-300">
                Categories
            </label>

            <?php
            $selectedCategories = [];
            foreach (explode(',', (string)($skill['category'] ?? '')) as $categoryItem) {
                $normalized = strtolower(trim($categoryItem));
                if ($normalized !== '') {
                    $selectedCategories[$normalized] = true;
                }
            }
            ?>

            <div class="grid gap-3 rounded-xl border border-white/10 bg-slate-900 p-4 sm:grid-cols-2">

                <?php
                $categoryLabels = [
                    'backend' => 'Backend & Core',
                    'database' => 'Database & ORM',
                    'frontend' => 'Frontend & UI',
                    'tools' => 'DevOps & Tools'
                ];

                foreach ($categoryLabels as $categoryValue => $label):
                ?>

                    <label class="flex items-center gap-3 text-sm text-slate-300">
                        <input
                            type="checkbox"
                            name="categories[]"
                            value="<?= htmlspecialchars($categoryValue) ?>"
                            <?= isset($selectedCategories[$categoryValue]) ? 'checked' : '' ?>
                            class="h-4 w-4 rounded border-white/10 bg-slate-800 text-purple-400 focus:ring-purple-400"
                        >
                        <?= htmlspecialchars($label) ?>
                    </label>

                <?php endforeach; ?>

            </div>

            <p class="mt-2 text-xs text-slate-500">
                Select one or more categories for this skill.
            </p>

        </div>


        <div>

            <label class="mb-2 block text-sm text-slate-300">
                Skill Level (%)
            </label>

            <input
                type="number"
                name="level"
                min="0"
                max="100"
                value="<?= (int)($skill['level'] ?? 85) ?>"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

        </div>


        <div>

            <label class="mb-2 block text-sm text-slate-300">
                Icon or logo URL
            </label>

            <input
                type="text"
                name="icon"
                value="<?= htmlspecialchars($skill['icon'] ?? '') ?>"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

            <p class="mt-2 text-xs text-slate-500">
                Use a Lucide icon name or a custom image/logo URL.
            </p>

        </div>


        <div>

            <label class="mb-2 block text-sm text-slate-300">
                Description
            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            ><?= htmlspecialchars($skill['description'] ?? '') ?></textarea>

        </div>


        <div>

            <label class="mb-2 block text-sm text-slate-300">
                Display Order
            </label>

            <input
                type="number"
                name="display_order"
                min="0"
                value="<?= (int)$skill['display_order'] ?>"
                class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-purple-400"
            >

        </div>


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
                Save Changes
            </button>

        </div>

    </form>

</div>

</body>
</html>
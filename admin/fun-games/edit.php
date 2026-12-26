<?php

require_once __DIR__ . '/common.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT id, title, description, url, icon, accent, featured, is_new, display_order FROM fun_games WHERE id = ? LIMIT 1');
if (!$stmt) {
    throw new RuntimeException('Could not prepare the game lookup: ' . $conn->error);
}
$stmt->bind_param('i', $id);
if (!$stmt->execute()) {
    throw new RuntimeException('Could not load the game: ' . $stmt->error);
}
$result = $stmt->get_result();
$formGame = $result->fetch_assoc();
$stmt->close();

if (!$formGame) {
    http_response_code(404);
    exit('Game not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isValidFunGamesCsrfToken()) {
        http_response_code(400);
        $error = 'Your session token was invalid. Refresh the page and try again.';
    } else {
        [$game, $error] = validateFunGameInput($_POST);
        $formGame = array_merge($_POST, $game);

        if ($error === '') {
            $stmt = $conn->prepare("
                UPDATE fun_games
                SET title = ?, description = ?, url = ?, icon = ?, accent = ?, featured = ?, is_new = ?, display_order = ?
                WHERE id = ?
            ");
            if (!$stmt) {
                throw new RuntimeException('Could not prepare the game update: ' . $conn->error);
            }
            $stmt->bind_param(
                'sssssiiii',
                $game['title'],
                $game['description'],
                $game['url'],
                $game['icon'],
                $game['accent'],
                $game['featured'],
                $game['is_new'],
                $game['display_order'],
                $id
            );
            if (!$stmt->execute()) {
                throw new RuntimeException('Could not update the game: ' . $stmt->error);
            }
            $stmt->close();
            header('Location: index.php?updated=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<div class="flex min-h-screen">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <main class="flex-1 p-5 md:p-8">
        <div class="mx-auto max-w-3xl">
            <a href="index.php" class="text-sm text-cyan-400 hover:text-cyan-300">← Back to games</a>
            <h1 class="mt-5 text-3xl font-bold">Edit game</h1>
            <p class="mt-2 text-sm text-slate-400">Update the game listing and home page highlights.</p>
            <?php if ($error !== ''): ?>
                <div class="mt-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-300"><?= escapeFunGameValue($error) ?></div>
            <?php endif; ?>
            <form method="post" class="mt-6 space-y-6 rounded-3xl border border-white/10 bg-white/[0.03] p-6 md:p-8">
                <input type="hidden" name="csrf_token" value="<?= escapeFunGameValue(funGamesCsrfToken()) ?>">
                <?php require __DIR__ . '/form-fields.php'; ?>
                <div class="flex gap-3 pt-2">
                    <a href="index.php" class="rounded-xl border border-white/10 px-5 py-3 text-sm text-slate-300 hover:bg-white/5">Cancel</a>
                    <button type="submit" class="rounded-xl bg-cyan-400 px-6 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Save changes</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>

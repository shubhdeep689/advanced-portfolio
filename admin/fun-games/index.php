<?php

require_once __DIR__ . '/common.php';

$message = '';
$messageType = 'success';

if (isset($_GET['added'])) {
    $message = 'Game added to Fun Space.';
} elseif (isset($_GET['updated'])) {
    $message = 'Game details updated.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isValidFunGamesCsrfToken()) {
        http_response_code(400);
        $message = 'Your session token was invalid. Refresh the page and try again.';
        $messageType = 'error';
    } else {
        $id = filter_var($_POST['delete_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            $message = 'Select a valid game to remove.';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare('DELETE FROM fun_games WHERE id = ?');
            if (!$stmt) {
                throw new RuntimeException('Could not prepare the game removal: ' . $conn->error);
            }
            $stmt->bind_param('i', $id);
            if (!$stmt->execute()) {
                throw new RuntimeException('Could not remove the game: ' . $stmt->error);
            }
            $message = $stmt->affected_rows > 0 ? 'Game removed from Fun Space.' : 'That game no longer exists.';
            $stmt->close();
        }
    }
}

$games = getFunGames($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fun Space Games | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<div class="flex min-h-screen">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <main class="min-w-0 flex-1 p-5 md:p-8">
        <div class="mx-auto max-w-7xl">
            <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">Fun Space Admin</p>
                    <h1 class="mt-2 text-3xl font-bold">Games</h1>
                    <p class="mt-2 text-sm text-slate-400">Add games, update their details, and control what appears on the home page.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="../dashboard.php" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5">Dashboard</a>
                    <a href="add.php" class="rounded-xl bg-cyan-400 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-300">+ Add Game</a>
                </div>
            </header>

            <?php if ($message !== ''): ?>
                <div class="mb-6 rounded-xl border px-4 py-3 text-sm <?= $messageType === 'error' ? 'border-red-400/20 bg-red-400/10 text-red-300' : 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300' ?>">
                    <?= escapeFunGameValue($message) ?>
                </div>
            <?php endif; ?>

            <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="border-b border-white/10 bg-white/[0.03]">
                            <tr>
                                <th class="px-5 py-4 text-xs uppercase tracking-wider text-slate-500">Game</th>
                                <th class="px-5 py-4 text-xs uppercase tracking-wider text-slate-500">Status</th>
                                <th class="px-5 py-4 text-xs uppercase tracking-wider text-slate-500">Home page</th>
                                <th class="px-5 py-4 text-xs uppercase tracking-wider text-slate-500">Order</th>
                                <th class="px-5 py-4 text-xs uppercase tracking-wider text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                        <?php if ($games !== []): ?>
                            <?php foreach ($games as $game): ?>
                                <tr class="align-top transition hover:bg-white/[0.02]">
                                    <td class="px-5 py-5">
                                        <div class="font-semibold"><?= escapeFunGameValue($game['icon']) ?> <?= escapeFunGameValue($game['title']) ?></div>
                                        <p class="mt-1 max-w-xl text-sm text-slate-500"><?= escapeFunGameValue($game['description']) ?></p>
                                        <?php if ($game['url'] !== ''): ?>
                                            <p class="mt-2 max-w-sm truncate text-xs text-cyan-300"><?= escapeFunGameValue($game['url']) ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-5 text-sm <?= $game['url'] === '' ? 'text-amber-300' : 'text-emerald-300' ?>">
                                        <?= $game['url'] === '' ? 'Coming soon' : 'Ready to play' ?>
                                    </td>
                                    <td class="px-5 py-5">
                                        <div class="flex flex-wrap gap-2">
                                            <?php if ($game['featured']): ?><span class="rounded-full bg-cyan-400/10 px-3 py-1 text-xs text-cyan-300">Featured</span><?php endif; ?>
                                            <?php if ($game['new']): ?><span class="rounded-full bg-purple-400/10 px-3 py-1 text-xs text-purple-300">New</span><?php endif; ?>
                                            <?php if (!$game['featured'] && !$game['new']): ?><span class="text-xs text-slate-500">Not highlighted</span><?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-5 py-5 text-sm text-slate-400"><?= (int) $game['display_order'] ?></td>
                                    <td class="px-5 py-5">
                                        <div class="flex gap-2">
                                            <a href="edit.php?id=<?= (int) $game['id'] ?>" class="rounded-lg border border-white/10 px-3 py-2 text-xs text-slate-300 hover:bg-white/5">Edit</a>
                                            <form method="post" onsubmit="return confirm('Remove this game from Fun Space?');">
                                                <input type="hidden" name="csrf_token" value="<?= escapeFunGameValue(funGamesCsrfToken()) ?>">
                                                <input type="hidden" name="delete_id" value="<?= (int) $game['id'] ?>">
                                                <button type="submit" class="rounded-lg border border-red-400/20 px-3 py-2 text-xs text-red-300 hover:bg-red-400/10">Remove</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center">
                                    <div class="text-4xl" aria-hidden="true">🎮</div>
                                    <h2 class="mt-4 font-semibold">No games listed yet</h2>
                                    <p class="mt-2 text-sm text-slate-500">Add a game here and it will appear in the public Fun Space catalog.</p>
                                    <a href="add.php" class="mt-5 inline-block rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950">Add your first game</a>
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

<?php

$games = require __DIR__ . '/games-data.php';
$readyGames = array_filter(
    $games,
    static fn(array $game): bool => trim((string) ($game['url'] ?? '')) !== ''
);
$currentFunPage = 'games';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#080d18">
    <meta name="description" content="Browse every game in the Fun Space arcade.">
    <title>Games | Fun Space</title>
    <link rel="stylesheet" href="fun.css?v=3">
</head>
<body>
<div class="fun-shell">
    <?php include __DIR__ . '/includes/navigation.php'; ?>

    <main class="main-content">
        <section class="library-heading">
            <div>
                <p class="eyebrow"><span class="eyebrow-light"></span> THE ARCADE</p>
                <h1>All <span>games.</span></h1>
                <p class="hero-description">Every game in one place. Pick something ready to play or keep an eye out for the next drop.</p>
            </div>
            <div class="library-count" aria-label="<?= count($games) ?> games listed, <?= count($readyGames) ?> ready to play">
                <strong><?= count($games) ?></strong>
                <span>GAMES<br>IN THE LIBRARY</span>
            </div>
        </section>

        <section class="games-section" aria-labelledby="games-heading">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">PICK A SLOT</p>
                    <h2 id="games-heading">Game library</h2>
                </div>
                <span class="ready-count"><?= count($readyGames) ?> READY TO PLAY</span>
            </div>

            <?php if ($games !== []): ?>
                <div class="games-grid">
                    <?php foreach ($games as $slot => $game): ?>
                        <?php
                        $gameSlot = $slot + 1;
                        include __DIR__ . '/includes/game-card.php';
                        ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">🎮</span>
                    <h3>No games listed yet</h3>
                    <p>When you make a game, add it to the Fun Space catalog and it will appear here.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>

<?php

$games = require __DIR__ . '/games-data.php';
$featuredGames = array_values(array_filter(
    $games,
    static fn(array $game): bool => !empty($game['featured']) || !empty($game['new'])
));
$currentFunPage = 'home';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#080d18">
    <meta name="description" content="A growing collection of quick games to play with friends.">
    <title>Fun Space | Shubh</title>
    <link rel="stylesheet" href="fun.css?v=3">
</head>
<body>
<div class="fun-shell">
    <?php include __DIR__ . '/includes/navigation.php'; ?>

    <main class="main-content" id="home">
        <section class="hero-panel">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-light"></span> YOUR FRIEND GROUP'S ARCADE</p>
                <h1>Pick your next <span>favorite.</span></h1>
                <p class="hero-description">Quick games, friendly competition, and new drops as they’re made. Bring your friends and jump in.</p>
                <div class="hero-actions">
                    <a class="primary-button" href="games.php">Explore all games <span aria-hidden="true">→</span></a>
                    <span class="hero-caption">Open to everyone · No account needed</span>
                </div>
            </div>

            <div class="hero-art" aria-hidden="true">
                <div class="art-orbit"></div>
                <div class="art-ring art-ring-one"></div>
                <div class="art-ring art-ring-two"></div>
                <div class="art-token">🎮</div>
                <span class="art-chip art-chip-one">GAME SELECT · 01</span>
                <span class="art-chip art-chip-two">PLAYER READY</span>
                <span class="art-spark art-spark-one">✦</span>
                <span class="art-spark art-spark-two">✧</span>
            </div>
        </section>

        <section class="games-section" aria-labelledby="featured-heading">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">CHAMBER SELECT</p>
                    <h2 id="featured-heading">Featured &amp; new</h2>
                </div>
                <a class="text-link" href="games.php">View every game <span aria-hidden="true">→</span></a>
            </div>

            <?php if ($featuredGames !== []): ?>
                <div class="games-grid featured-grid">
                    <?php foreach ($featuredGames as $slot => $game): ?>
                        <?php
                        $gameSlot = $slot + 1;
                        include __DIR__ . '/includes/game-card.php';
                        ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">✦</span>
                    <h3>Your featured slots are ready</h3>
                    <p>Add a game to the Fun Space catalog and mark it featured or new to show it here.</p>
                    <a class="text-link" href="games.php">Open the games page <span aria-hidden="true">→</span></a>
                </div>
            <?php endif; ?>
        </section>

        <section class="friends-callout">
            <div>
                <p class="eyebrow">MADE FOR GAME NIGHT</p>
                <h2>New games land here first.</h2>
                <p>Browse the full collection and see what’s ready to play.</p>
            </div>
            <a class="secondary-button" href="games.php">Browse games <span aria-hidden="true">→</span></a>
        </section>
    </main>
</div>
</body>
</html>

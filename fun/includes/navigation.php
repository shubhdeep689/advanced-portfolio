<?php

$currentFunPage = $currentFunPage ?? 'home';
$homeActive = $currentFunPage === 'home';
$gamesActive = $currentFunPage === 'games';

?>

<aside class="desktop-sidebar">
    <a class="sidebar-brand" href="index.php">
        <span class="brand-icon" aria-hidden="true">🎮</span>
        <span class="brand-text">
            <strong>FUN SPACE</strong>
            <small>OPEN PLAYGROUND</small>
        </span>
    </a>

    <div class="sidebar-label">PLAYGROUND</div>
    <nav class="sidebar-nav" aria-label="Fun Space">
        <a class="sidebar-link<?= $homeActive ? ' is-active' : '' ?>" href="index.php"<?= $homeActive ? ' aria-current="page"' : '' ?>>
            <span aria-hidden="true">⌂</span> Home
        </a>
        <a class="sidebar-link<?= $gamesActive ? ' is-active' : '' ?>" href="games.php"<?= $gamesActive ? ' aria-current="page"' : '' ?>>
            <span aria-hidden="true">🎮</span> Games
        </a>
    </nav>

    <div class="sidebar-bottom">
        <span class="public-badge"><i aria-hidden="true"></i> OPEN TO EVERYONE</span>
        <a class="portfolio-button" href="/portfolio/index.php">
            <span>Back to portfolio</span>
            <span aria-hidden="true">↗</span>
        </a>
    </div>
</aside>

<header class="mobile-header">
    <a class="mobile-brand" href="index.php">
        <span class="brand-icon" aria-hidden="true">🎮</span>
        <span class="brand-text">
            <strong>FUN SPACE</strong>
            <small>OPEN PLAYGROUND</small>
        </span>
    </a>
    <a class="mobile-games-link" href="games.php">Browse games <span aria-hidden="true">→</span></a>
</header>

<nav class="mobile-bottom-nav" aria-label="Main navigation">
    <a class="<?= $homeActive ? 'is-active' : '' ?>" href="index.php"<?= $homeActive ? ' aria-current="page"' : '' ?>>
        <span aria-hidden="true">⌂</span><small>Home</small>
    </a>
    <a class="<?= $gamesActive ? 'is-active' : '' ?>" href="games.php"<?= $gamesActive ? ' aria-current="page"' : '' ?>>
        <span aria-hidden="true">🎮</span><small>Games</small>
    </a>
    <a class="mobile-portfolio-link" href="/portfolio/index.php">
        <span aria-hidden="true">↗</span><small>Portfolio</small>
    </a>
</nav>

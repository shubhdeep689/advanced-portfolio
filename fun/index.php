<?php

require_once __DIR__ . '/auth.php';

$username = $_SESSION['fun_username'] ?? 'Friend';

$menuItems = [
    [
        'title' => 'Reaction',
        'subtitle' => 'TEST',
        'icon' => '⚡',
        'url' => 'games/paper/index.php',
        'position' => 'top',
        'color' => 'cyan',
    ],
    [
        'title' => 'Snake',
        'subtitle' => 'GAME',
        'icon' => '🐍',
        'url' => '#',
        'position' => 'right-top',
        'color' => 'green',
        'locked' => true,
    ],
    [
        'title' => 'Pong',
        'subtitle' => 'GAME',
        'icon' => '🏓',
        'url' => '#',
        'position' => 'right-bottom',
        'color' => 'purple',
        'locked' => true,
    ],
    [
        'title' => 'Quiz',
        'subtitle' => 'ABOUT ME',
        'icon' => '❓',
        'url' => '#',
        'position' => 'left-bottom',
        'color' => 'yellow',
        'locked' => true,
    ],
    [
        'title' => 'More',
        'subtitle' => 'COMING',
        'icon' => '✦',
        'url' => '#',
        'position' => 'left-top',
        'color' => 'blue',
        'locked' => true,
    ],
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Fun Space | Shubh</title>

    <link
        rel="stylesheet"
        href="fun.css"
    >

</head>

<body>

<div class="fun-page">

    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- =========================================
         SIDEBAR
    ========================================== -->

    <aside class="fun-sidebar" id="funSidebar">

        <!-- Logo -->

        <div class="sidebar-logo">

            <div class="sidebar-logo-icon">
                🎮
            </div>

            <div>
                <strong>FUN SPACE</strong>
                <span>PRIVATE PLAYGROUND</span>
            </div>

        </div>


        <!-- User -->

        <div class="sidebar-user">

            <div class="user-avatar">
                <?= strtoupper(substr($username, 0, 1)) ?>
            </div>

            <div class="user-details">

                <strong>
                    <?= htmlspecialchars($username) ?>
                </strong>

                <span>
                    MEMBER
                </span>

            </div>

        </div>


        <!-- Navigation -->

        <nav class="sidebar-nav">

            <p class="nav-heading">
                PLAYGROUND
            </p>

            <a
                href="index.php"
                class="side-link active"
            >
                <span>⌂</span>
                <strong>Home</strong>
            </a>


            <a
                href="#games"
                class="side-link"
            >
                <span>🎮</span>
                <strong>Games</strong>
            </a>


            <a
                href="#scores"
                class="side-link"
            >
                <span>🏆</span>
                <strong>Scores</strong>
            </a>


            <a
                href="#profile"
                class="side-link"
            >
                <span>👤</span>
                <strong>Profile</strong>
            </a>


            <p class="nav-heading second">
                SPACE
            </p>


            <a
                href="#about"
                class="side-link"
            >
                <span>✦</span>
                <strong>About</strong>
            </a>


            <a
                href="#settings"
                class="side-link"
            >
                <span>⚙</span>
                <strong>Settings</strong>
            </a>

        </nav>


        <!-- Bottom -->

        <div class="sidebar-bottom">

            <div class="online-status">

                <span></span>

                PRIVATE MODE

            </div>


            <a
                href="logout.php"
                class="logout-link"
            >

                <span>↪</span>

                Logout

            </a>

        </div>

    </aside>


    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <main class="fun-main">


        <!-- TOP BAR -->

        <header class="fun-topbar">

            <div class="mobile-brand">

                🎮 FUN SPACE

            </div>


            <div class="top-user">

                <span>
                    👋 <?= htmlspecialchars($username) ?>
                </span>

            </div>

        </header>


        <!-- INTRO -->

        <section class="intro">

            <p class="intro-label">
                SHUBH'S PRIVATE PLAYGROUND
            </p>

            <h1>
                Pick your
                <span>fun.</span>
            </h1>

            <p class="intro-text">
                Spin the cylinder. Choose a chamber.
                Let's see what happens.
            </p>

        </section>


        <!-- =========================================
             REVOLVER
        ========================================== -->

        <section class="revolver-area">

            <div class="revolver">


                <!-- CYLINDER -->

                <div class="cylinder">

                    <div class="cylinder-inner"></div>


                    <?php foreach ($menuItems as $item): ?>

                        <button
                            type="button"
                            class="chamber chamber-<?= htmlspecialchars($item['position']) ?> <?= htmlspecialchars($item['color']) ?> <?= !empty($item['locked']) ? 'locked' : '' ?>"
                            data-url="<?= htmlspecialchars($item['url']) ?>"
                            data-title="<?= htmlspecialchars($item['title']) ?>"
                            <?= !empty($item['locked']) ? 'disabled' : '' ?>
                        >

                            <span class="chamber-icon">
                                <?= $item['icon'] ?>
                            </span>

                            <span class="chamber-title">
                                <?= htmlspecialchars($item['title']) ?>
                            </span>

                            <span class="chamber-subtitle">
                                <?= htmlspecialchars($item['subtitle']) ?>
                            </span>

                            <?php if (!empty($item['locked'])): ?>

                                <span class="lock">
                                    🔒
                                </span>

                            <?php endif; ?>

                        </button>

                    <?php endforeach; ?>


                    <!-- CENTER BUTTON -->

                    <button
                        type="button"
                        class="cylinder-center"
                        id="spinButton"
                    >

                        <span class="spin-icon">
                            +
                        </span>

                        <span class="spin-text">
                            SPIN
                        </span>

                    </button>

                </div>


                <!-- METAL FRAME -->

                <div class="revolver-frame"></div>


                <!-- HAMMER -->

                <div class="hammer"></div>


                <!-- TRIGGER -->

                <div class="trigger-guard">

                    <div class="trigger"></div>

                </div>


                <!-- GRIP -->

                <div class="grip">

                    <div class="grip-panel">

                        <span>
                            SHUBH
                        </span>

                    </div>

                </div>

            </div>

        </section>


        <!-- STATUS -->

        <section class="game-status">

            <div class="status-light"></div>

            <span id="statusText">
                SELECT A CHAMBER
            </span>

        </section>


    </main>

</div>


<script>

const chambers =
    document.querySelectorAll('.chamber');

const spinButton =
    document.getElementById('spinButton');

const statusText =
    document.getElementById('statusText');

const mobileMenuToggle =
    document.getElementById('mobileMenuToggle');

const funSidebar =
    document.getElementById('funSidebar');


mobileMenuToggle.addEventListener('click', () => {
    const isOpen = funSidebar.classList.toggle('mobile-open');
    mobileMenuToggle.setAttribute('aria-expanded', String(isOpen));
});


// =========================================
// CHAMBER CLICK
// =========================================

chambers.forEach(chamber => {

    chamber.addEventListener('click', () => {

        const url =
            chamber.dataset.url;

        const title =
            chamber.dataset.title;

        if (!url || url === '#') {
            return;
        }

        statusText.textContent =
            title.toUpperCase() + ' SELECTED';

        chamber.classList.add('selected');

        setTimeout(() => {

            window.location.href = url;

        }, 400);

    });

});


// =========================================
// SPIN
// =========================================

spinButton.addEventListener('click', () => {

    const cylinder =
        document.querySelector('.cylinder');

    statusText.textContent =
        'SPINNING...';

    cylinder.classList.add('spinning');

    setTimeout(() => {

        cylinder.classList.remove('spinning');

        statusText.textContent =
            'SELECT A CHAMBER';

    }, 1300);

});

</script>

</body>

</html>
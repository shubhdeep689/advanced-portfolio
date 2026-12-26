<?php

$gameUrl = trim((string) ($game['url'] ?? ''));
$gameAccent = preg_replace('/[^a-z0-9-]/i', '', (string) ($game['accent'] ?? 'cyan'));
$gameSlot = isset($gameSlot) ? (int) $gameSlot : 1;

?>

<article class="game-card accent-<?= htmlspecialchars($gameAccent, ENT_QUOTES, 'UTF-8') ?>">
    <div class="game-card-top">
        <span class="game-card-icon" aria-hidden="true"><?= htmlspecialchars((string) ($game['icon'] ?? '🎮'), ENT_QUOTES, 'UTF-8') ?></span>
        <div class="game-card-labels">
            <span class="slot-label">SLOT <?= str_pad((string) $gameSlot, 2, '0', STR_PAD_LEFT) ?></span>
            <?php if (!empty($game['new'])): ?>
                <span class="game-tag tag-new">NEW</span>
            <?php elseif (!empty($game['featured'])): ?>
                <span class="game-tag tag-featured">FEATURED</span>
            <?php endif; ?>
        </div>
    </div>

    <h3><?= htmlspecialchars((string) ($game['title'] ?? 'Untitled game'), ENT_QUOTES, 'UTF-8') ?></h3>
    <p><?= htmlspecialchars((string) ($game['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>

    <div class="game-card-footer">
        <span class="game-status<?= $gameUrl === '' ? ' is-coming-soon' : ' is-ready' ?>">
            <i aria-hidden="true"></i>
            <?= $gameUrl === '' ? 'COMING SOON' : 'READY TO PLAY' ?>
        </span>
        <?php if ($gameUrl !== ''): ?>
            <a class="game-action" href="<?= htmlspecialchars($gameUrl, ENT_QUOTES, 'UTF-8') ?>">
                Play now <span aria-hidden="true">→</span>
            </a>
        <?php else: ?>
            <span class="game-action is-disabled" aria-disabled="true">Coming soon</span>
        <?php endif; ?>
    </div>
</article>

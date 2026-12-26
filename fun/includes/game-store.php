<?php

require_once __DIR__ . '/../../includes/db.php';

function ensureFunGamesTable(mysqli $conn): void
{
    $result = $conn->query("
        CREATE TABLE IF NOT EXISTS fun_games (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(120) NOT NULL,
            description TEXT NOT NULL,
            url VARCHAR(500) NOT NULL DEFAULT '',
            icon VARCHAR(32) NOT NULL DEFAULT '🎮',
            accent VARCHAR(16) NOT NULL DEFAULT 'cyan',
            featured TINYINT(1) NOT NULL DEFAULT 0,
            is_new TINYINT(1) NOT NULL DEFAULT 0,
            display_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_fun_games_order (display_order, id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$result) {
        throw new RuntimeException('Could not initialize the Fun Space game catalog: ' . $conn->error);
    }
}

function getFunGames(mysqli $conn): array
{
    $result = $conn->query("
        SELECT id, title, description, url, icon, accent, featured, is_new, display_order
        FROM fun_games
        ORDER BY display_order ASC, id ASC
    ");

    if (!$result) {
        throw new RuntimeException('Could not load the Fun Space game catalog: ' . $conn->error);
    }

    $games = [];
    while ($game = $result->fetch_assoc()) {
        $game['featured'] = (bool) $game['featured'];
        $game['new'] = (bool) $game['is_new'];
        $games[] = $game;
    }

    return $games;
}

ensureFunGamesTable($conn);

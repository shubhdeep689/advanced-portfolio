<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../fun/includes/game-store.php';

function funGamesCsrfToken(): string
{
    if (empty($_SESSION['fun_games_csrf_token'])) {
        $_SESSION['fun_games_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['fun_games_csrf_token'];
}

function isValidFunGamesCsrfToken(): bool
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    return is_string($submittedToken)
        && isset($_SESSION['fun_games_csrf_token'])
        && hash_equals($_SESSION['fun_games_csrf_token'], $submittedToken);
}

function escapeFunGameValue($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function validateFunGameInput(array $input): array
{
    $allowedAccents = ['cyan', 'green', 'purple', 'amber'];
    $game = [
        'title' => trim((string) ($input['title'] ?? '')),
        'description' => trim((string) ($input['description'] ?? '')),
        'url' => trim((string) ($input['url'] ?? '')),
        'icon' => trim((string) ($input['icon'] ?? '🎮')),
        'accent' => (string) ($input['accent'] ?? 'cyan'),
        'featured' => isset($input['featured']) ? 1 : 0,
        'is_new' => isset($input['is_new']) ? 1 : 0,
        'display_order' => filter_var($input['display_order'] ?? '0', FILTER_VALIDATE_INT),
    ];

    if ($game['title'] === '') {
        return [$game, 'Game title is required.'];
    }

    if (mb_strlen($game['title']) > 120 || strlen($game['url']) > 500 || strlen($game['icon']) > 32) {
        return [$game, 'The title, game URL, or icon is too long.'];
    }

    if ($game['display_order'] === false || $game['display_order'] < 0) {
        return [$game, 'Display order must be a non-negative whole number.'];
    }

    if (!in_array($game['accent'], $allowedAccents, true)) {
        return [$game, 'Choose a valid card color.'];
    }

    if ($game['url'] !== '') {
        $isHttpUrl = filter_var($game['url'], FILTER_VALIDATE_URL)
            && in_array(strtolower((string) parse_url($game['url'], PHP_URL_SCHEME)), ['http', 'https'], true);
        $isLocalPath = !str_starts_with($game['url'], '//')
            && preg_match('/^[a-zA-Z0-9._~!$&\'()*+,;=@%\/?#-]+$/', $game['url'])
            && !preg_match('/(?:^|\/)\.\.(?:\/|$)/', $game['url']);

        if (!$isHttpUrl && !$isLocalPath) {
            return [$game, 'Enter an http(s) URL or a local game path, or leave it blank for coming soon.'];
        }
    }

    if ($game['icon'] === '') {
        $game['icon'] = '🎮';
    }

    return [$game, ''];
}

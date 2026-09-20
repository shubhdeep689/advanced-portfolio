<?php

function fun_env(string $key, $default = null)
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null) {
        return $default;
    }

    $value = trim((string) $value);

    return $value === '' ? $default : $value;
}

function fun_invite_code(): ?string
{
    $code = fun_env('FUN_INVITE_CODE');

    return $code !== null && $code !== '' ? $code : null;
}

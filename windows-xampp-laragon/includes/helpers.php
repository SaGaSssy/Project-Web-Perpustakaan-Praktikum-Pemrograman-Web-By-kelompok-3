<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $data = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $data;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function current_user_name(): string
{
    return $_SESSION['user']['name'] ?? 'Pengguna';
}

function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function to_int(mixed $value): int
{
    return (int) ($value ?? 0);
}

function format_date_id(?string $value): string
{
    if (!$value) {
        return '-';
    }

    $time = strtotime($value);
    if ($time === false) {
        return $value;
    }

    return date('d-m-Y', $time);
}

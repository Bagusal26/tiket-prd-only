<?php

declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $submitted): bool
{
    if ($submitted === null || empty($_SESSION['_csrf_token'])) {
        return false;
    }
    return hash_equals((string) $_SESSION['_csrf_token'], $submitted);
}

function session_owner_token(): string
{
    if (empty($_SESSION['_owner_token']) || !is_string($_SESSION['_owner_token'])) {
        $_SESSION['_owner_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['_owner_token'];
}

function format_rp(int|float $amount): string
{
    $rounded = (int) round((float) $amount);
    $formatted = number_format(abs($rounded), 0, ',', '.');
    return $rounded < 0 ? '-Rp' . $formatted : 'Rp' . $formatted;
}

function format_duration(int $minutes): string
{
    $hours = intdiv($minutes, 60);
    $mins = $minutes % 60;
    return sprintf('%dj %dm', $hours, $mins);
}

/**
 * @return array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}>
 */
function build_date_options(): array
{
    $daysId = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    $monthsId = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta'));
    $result = [];

    foreach ([13, 14, 15] as $offset) {
        $dt = $today->modify('+' . $offset . ' days');
        $dayName = $daysId[(int) $dt->format('w')];
        $monthName = $monthsId[(int) $dt->format('n')];
        $dayNum = (int) $dt->format('j');
        $year = $dt->format('Y');

        $result[$offset] = [
            'offset' => $offset,
            'iso' => $dt->format('Y-m-d'),
            'short' => sprintf('%s, %d %s', $dayName, $dayNum, $monthName),
            'full' => sprintf('%s, %d %s %s', $dayName, $dayNum, $monthName, $year),
            'has_flights' => $offset !== 13,
        ];
    }

    return $result;
}

function flash_set(string $key, mixed $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    if (!isset($_SESSION['_flash'][$key])) {
        return $default;
    }
    $val = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function route_url(string $route, array $params = []): string
{
    $query = array_merge(['route' => $route], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect_to(string $route, array $params = []): never
{
    header('Location: ' . route_url($route, $params));
    exit;
}

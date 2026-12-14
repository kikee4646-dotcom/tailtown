<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function mmk($amount): string
{
    return number_format((float) $amount) . ' MMK';
}
function url(string $page = 'home', array $query = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $query);
}
function asset(string $path): string
{
    return 'assets/' . ltrim($path, '/');
}
function image_url(?string $path): string
{
    if (!$path) {
        return asset('images/placeholder.jpg');
    }
    return str_starts_with($path, 'uploads/') ? $path : asset($path);
}
function redirect(string $page = 'home', array $query = []): never
{
    header('Location: ' . url($page, $query));
    exit;
}
function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
function wants_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
function remember_old(array $values): void
{
    $_SESSION['old'] = $values;
}
function take_old(): array
{
    $old = $_SESSION['old'] ?? [];
    unset($_SESSION['old']);
    return $old;
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        if (wants_json()) {
            json_response(['ok' => false, 'message' => 'Your session has expired. Refresh the page and try again.'], 419);
        }
        flash('error', 'Your session has expired. Please try again.');
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url()));
        exit;
    }
}
function months_label(?int $months): string
{
    if ($months === null) {
        return '';
    }
    return $months . ($months === 1 ? ' month' : ' months');
}
function item_info(array $item): string
{
    if ($item['item_kind'] === 'pet') {
        return implode(' · ', array_filter([$item['group_name'], months_label($item['age_months']), $item['gender']]));
    }
    return $item['group_name'];
}
function icon(string $name, int $size = 20, string $class = ''): string
{
    static $paths = [
        'cart' => '<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2.5 3.5h2.6l2.3 11.6a1.6 1.6 0 0 0 1.6 1.3h8.6a1.6 1.6 0 0 0 1.6-1.2l1.6-7.2H6.2"/>',
        'chevron-down' => '<path d="M6 9l6 6 6-6"/>',
        'chevron-left' => '<path d="M15 6l-6 6 6 6"/>',
        'chevron-right' => '<path d="M9 6l6 6-6 6"/>',
        'arrow' => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 20.5c1.6-3.6 4.5-5.5 8-5.5s6.4 1.9 8 5.5"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
        'menu' => '<path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/>',
        'close' => '<path d="M6 6l12 12"/><path d="M18 6L6 18"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'search-x' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/><path d="M8.5 8.5l5 5"/><path d="M13.5 8.5l-5 5"/>',
        'filter' => '<path d="M4 6h16"/><path d="M7 12h10"/><path d="M10 18h4"/>',
        'minus' => '<path d="M5 12h14"/>',
        'plus' => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'trash' => '<path d="M4 7h16"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12"/><path d="M9 7V4h6v3"/>',
        'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'bang' => '<path d="M12 6.5v7"/><path d="M12 17.5h.01"/>',
        'alert' => '<circle cx="12" cy="12" r="9.5"/><path d="M12 7.5v5.5"/><path d="M12 16.5h.01"/>',
        'info' => '<circle cx="12" cy="12" r="9.5"/><path d="M12 11v6"/><path d="M12 7.5h.01"/>',
        'pin' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/>',
        'grid' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
        'box' => '<path d="M3.5 8l8.5-4.5L20.5 8v8L12 20.5 3.5 16z"/><path d="M3.5 8L12 12.5 20.5 8"/><path d="M12 12.5v8"/>',
        'tag' => '<path d="M20.5 13.5l-7 7a2 2 0 0 1-2.8 0L3.5 13.3V3.5h9.8l7.2 7.2a2 2 0 0 1 0 2.8z"/><circle cx="8" cy="8" r="1.6"/>',
        'edit' => '<path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16z"/><path d="M13.5 6.5l4 4"/>',
        'megaphone' => '<path d="M3 11v2a2 2 0 0 0 2 2h2l5 4V5L7 9H5a2 2 0 0 0-2 2z"/><path d="M16 8.5a5 5 0 0 1 0 7"/><path d="M19 5.5a9 9 0 0 1 0 13"/>',
        'external' => '<path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'upload' => '<path d="M12 16V4"/><path d="M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>',
    ];
    if ($name === 'paw') {
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="shrink-0 ' . $class . '"><ellipse cx="12" cy="15.6" rx="5" ry="4.2"/><ellipse cx="5.6" cy="10" rx="2.1" ry="2.6"/><ellipse cx="9.4" cy="6.2" rx="2.1" ry="2.6"/><ellipse cx="14.6" cy="6.2" rx="2.1" ry="2.6"/><ellipse cx="18.4" cy="10" rx="2.1" ry="2.6"/></svg>';
    }
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0 ' . $class . '">' . ($paths[$name] ?? '') . '</svg>';
}
function render(string $__file, array $__data = [], string $__layout = 'shop'): void
{
    extract($__data, EXTR_SKIP);
    $isAdmin = $__layout === 'admin';
    $flash = take_flash();
    require SRC_PATH . '/layouts/header.php';
    require SRC_PATH . ($isAdmin ? '/layouts/sidebar.php' : '/layouts/navbar.php');
    require SRC_PATH . '/' . $__file . '.php';
    require SRC_PATH . '/layouts/footer.php';
}
function partial(string $__partial, array $__data = []): void
{
    extract($__data, EXTR_SKIP);
    require SRC_PATH . '/views/partials/' . $__partial . '.php';
}

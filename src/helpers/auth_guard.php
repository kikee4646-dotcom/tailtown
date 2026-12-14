<?php
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}
function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}
function require_login(): void
{
    if (!is_logged_in()) {
        flash('info', 'Please sign in to continue');
        redirect('login');
    }
}
function require_admin(): void
{
    if (!is_logged_in()) {
        flash('info', 'Please sign in with an admin account');
        redirect('login');
    }
    if (!is_admin()) {
        flash('error', 'This area is for store admins only');
        redirect('home');
    }
}
function first_name(): string
{
    $name = current_user()['name'] ?? '';
    return explode(' ', trim($name))[0] ?? '';
}

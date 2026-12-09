<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function score_label(float $score): string {
    if ($score >= 3.5) return 'Sangat Baik';
    if ($score >= 2.5) return 'Baik';
    if ($score >= 1.5) return 'Cukup';
    return 'Kurang';
}
function score_badge(float $score): string {
    if ($score >= 3.5) return 'success';
    if ($score >= 2.5) return 'info';
    if ($score >= 1.5) return 'warning';
    return 'danger';
}

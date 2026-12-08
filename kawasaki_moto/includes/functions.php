<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_logged_in(): bool { return current_user() !== null; }
function require_login(): void { if (!is_logged_in()) { flash('error', 'Duhet të kyçesh për të vazhduar.'); redirect('login.php'); } }
function require_role(string $role): void { require_login(); if ((current_user()['role'] ?? '') !== $role) { http_response_code(403); exit('Nuk ke autorizim për këtë faqe.'); } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Kërkesë e pavlefshme. Rifresko faqen dhe provo përsëri.'); } }
function flash(string $type, ?string $message = null): ?string { if ($message !== null) { $_SESSION['flash'][$type] = $message; return null; } $m = $_SESSION['flash'][$type] ?? null; unset($_SESSION['flash'][$type]); return $m; }
function money(float|int|string $amount): string { return number_format((float)$amount, 0, ',', '.') . ' €'; }
function bike_image(?string $image): string { return $image ?: 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1000&q=85'; }

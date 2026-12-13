<?php
declare(strict_types=1);

// Escape output (prevents XSS)
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function view(string $name, array $data = []): void
{
    extract($data);
    require BASE_PATH . '/app/views/layout/header.php';
    require BASE_PATH . '/app/views/' . $name . '.php';
    require BASE_PATH . '/app/views/layout/footer.php';
}

function config(string $key): mixed
{
    static $c = null;
    $c ??= require BASE_PATH . '/app/config/config.php';
    return $c[$key] ?? null;
}

function url(string $path = '/'): string
{
    return rtrim((string) config('base_url'), '/') . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

// ---- CSRF protection ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit('Session expired. Please go back and try again.');
    }
}

// ---- Auth guards (used from Day 2 onward) ----
function require_login(): void
{
    if (!current_user()) {
        redirect('/login');
    }
}

function require_admin(): void
{
    $user = current_user();
    if (!$user || $user['role'] !== 'admin') {
        http_response_code(403);
        exit('Access denied');
    }
}
// ---- Flash messages (one-time notices) ----
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pull_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ---- Product images ----
// Photos are saved in public/uploads/products/ so the browser can load them directly.
function product_image_dir(): string
{
    return BASE_PATH . '/public/uploads/products';
}

function product_image_name_ok(?string $file): bool
{
    return $file !== null && $file !== '' && preg_match('/^[A-Za-z0-9._-]+$/', $file) === 1;
}

// URL for a stored photo, or null when the product has none (cards then show the plate placeholder).
function product_image_url(?string $file): ?string
{
    return product_image_name_ok($file) ? url('/uploads/products/' . $file) : null;
}

// Validates and stores an uploaded photo. Returns the saved file name,
// null when no file was chosen, or throws RuntimeException with a user-friendly message.
function save_product_image(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image could not be uploaded. Please try again.');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('That image is too large. The maximum size is 2 MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if ($ext === null) {
        throw new RuntimeException('Only JPG, PNG or WebP images are allowed.');
    }

    $dir = product_image_dir();
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('The images folder could not be created on the server.');
    }

    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('The image could not be saved on the server.');
    }
    return $name;
}

function delete_product_image(?string $file): void
{
    if (!product_image_name_ok($file)) {
        return;
    }
    $path = product_image_dir() . '/' . $file;
    if (is_file($path)) {
        @unlink($path);
    }
}


// ---- Login required to order ----
// Remembers where the visitor was, so they land back there after logging in or signing up.
// Only internal paths are stored (no external redirects).
function remember_return(?string $path = null): void
{
    if ($path === null) {
        $path = '/menu';
        $ref  = parse_url($_SERVER['HTTP_REFERER'] ?? '');
        $host = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        if ($ref && isset($ref['host'], $ref['path']) && $ref['host'] === $host) {
            $base = rtrim((string) config('base_url'), '/');
            $p    = $ref['path'];
            if ($base !== '' && str_starts_with($p, $base)) {
                $p = substr($p, strlen($base));
            }
            $path = ($p === '' ? '/' : $p) . (isset($ref['query']) ? '?' . $ref['query'] : '');
        }
    }
    $internal = $path === '/' || preg_match('#^/[^/\\\\]#', $path) === 1;
    if ($internal && preg_match('#^/(login|register|logout)#', $path) !== 1) {
        $_SESSION['return_to'] = $path;
    }
}

function pull_return(string $default = '/'): string
{
    $p = $_SESSION['return_to'] ?? $default;
    unset($_SESSION['return_to']);
    $ok = is_string($p) && ($p === '/' || preg_match('#^/[^/\\\\]#', $p) === 1);
    return $ok ? $p : $default;
}

function require_login_to_order(?string $returnTo = null): void
{
    if (current_user()) {
        return;
    }
    remember_return($returnTo);
    flash('error', 'Please log in or sign up to start your order.');
    redirect('/login');
}

// Full address (https://host/...) for links that leave the site, e.g. Paystack's return page.
function absolute_url(string $path): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') === '443';
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($path);
}

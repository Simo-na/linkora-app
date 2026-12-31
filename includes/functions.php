<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function profile_image_url(?string $path): ?string
{
    $filename = $path ? basename($path) : '';
    if (!$filename || ($path !== $filename && $path !== 'uploads/profiles/' . $filename) || !is_file(__DIR__ . '/../uploads/profiles/' . $filename)) {
        return null;
    }
    return url('uploads/profiles/' . rawurlencode($filename));
}

function profile_image_filename(?string $path): ?string
{
    $filename = $path ? basename($path) : '';
    if (!$filename || ($path !== $filename && $path !== 'uploads/profiles/' . $filename)) {
        return null;
    }
    return __DIR__ . '/../uploads/profiles/' . $filename;
}

function service_image_url(?string $path): ?string
{
    $filename = $path ? basename($path) : '';
    if (!$filename || ($path !== $filename && $path !== 'uploads/services/' . $filename) || !is_file(__DIR__ . '/../uploads/services/' . $filename)) {
        return null;
    }
    return url('uploads/services/' . rawurlencode($filename));
}

function service_image_filename(?string $path): ?string
{
    $filename = $path ? basename($path) : '';
    if (!$filename || ($path !== $filename && $path !== 'uploads/services/' . $filename)) {
        return null;
    }
    return __DIR__ . '/../uploads/services/' . $filename;
}

function store_service_image(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] < 1 || $file['size'] > MAX_SERVICE_IMAGE_SIZE || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Service image must be a valid file under 5 MB.');
    }
    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $mimeExtensions = ['image/jpeg' => ['jpg', 'jpeg'], 'image/png' => ['png'], 'image/webp' => ['webp']];
    if (!isset($mimeExtensions[$mime]) || !in_array($extension, $mimeExtensions[$mime], true) || @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('Only JPG, JPEG, PNG and WebP images are allowed.');
    }
    $storedExtension = $mime === 'image/jpeg' ? 'jpg' : $extension;
    $filename = bin2hex(random_bytes(16)) . '.' . $storedExtension;
    if (!is_dir(UPLOAD_SERVICE_DIR) && !mkdir(UPLOAD_SERVICE_DIR, 0755, true)) {
        throw new RuntimeException('The service upload directory could not be created.');
    }
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_SERVICE_DIR . $filename)) {
        throw new RuntimeException('Unable to save the service image.');
    }
    return 'uploads/services/' . $filename;
}

function category_image_url(?string $path): ?string
{
    $filename = $path ? basename($path) : '';
    if (!$filename || ($path !== $filename && $path !== 'uploads/categories/' . $filename) || !is_file(__DIR__ . '/../uploads/categories/' . $filename)) {
        return null;
    }
    return url('uploads/categories/' . rawurlencode($filename));
}

function category_image_filename(?string $path): ?string
{
    $filename = $path ? basename($path) : '';
    if (!$filename || ($path !== $filename && $path !== 'uploads/categories/' . $filename)) {
        return null;
    }
    return __DIR__ . '/../uploads/categories/' . $filename;
}

function store_category_image(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] < 1 || $file['size'] > MAX_CATEGORY_IMAGE_SIZE || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Category image must be a valid file under 5 MB.');
    }
    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $mimeExtensions = ['image/jpeg' => ['jpg', 'jpeg'], 'image/png' => ['png'], 'image/webp' => ['webp']];
    if (!isset($mimeExtensions[$mime]) || !in_array($extension, $mimeExtensions[$mime], true) || @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('Only JPG, JPEG, PNG and WebP images are allowed.');
    }
    $storedExtension = $mime === 'image/jpeg' ? 'jpg' : $extension;
    $filename = bin2hex(random_bytes(16)) . '.' . $storedExtension;
    if (!is_dir(UPLOAD_CATEGORY_DIR) && !mkdir(UPLOAD_CATEGORY_DIR, 0755, true)) {
        throw new RuntimeException('The category upload directory could not be created.');
    }
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_CATEGORY_DIR . $filename)) {
        throw new RuntimeException('Unable to save the category image.');
    }
    return 'uploads/categories/' . $filename;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Your form session has expired. Please go back and try again.');
    }
}

function post_only(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
}

function valid_password(string $password): bool
{
    return strlen($password) >= 10
        && preg_match('/[a-z]/', $password)
        && preg_match('/[A-Z]/', $password)
        && preg_match('/\d/', $password)
        && preg_match('/[^a-zA-Z\d]/', $password);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'role' => $user['role'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function dashboard_path_for_role(string $role): string
{
    return match ($role) {
        'customer' => 'customer/dashboard.php',
        'provider' => 'provider/dashboard.php',
        'admin' => 'admin/dashboard.php',
        default => 'login.php',
    };
}

function validate_phone(string $phone): bool
{
    return (bool) preg_match('/^\+?[0-9][0-9\s\-()]{6,28}$/', $phone);
}

function status_label(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}

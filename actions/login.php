<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
post_only();
verify_csrf();

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_flash('error', 'Enter your email address and password.');
    redirect('login.php');
}

try {
    $statement = db()->prepare('SELECT id, role, full_name, email, password, status FROM users WHERE email = ? LIMIT 1');
    $statement->execute([$email]);
    $user = $statement->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        set_flash('error', 'Invalid email address or password.');
        redirect('login.php');
    }
    if ($user['status'] !== 'active') {
        set_flash('error', 'This account is not active. Please contact support.');
        redirect('login.php');
    }
    db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
    login_user($user);
    redirect(dashboard_path_for_role($user['role']));
} catch (Throwable $exception) {
    error_log('Login error: ' . $exception->getMessage());
    set_flash('error', 'We could not sign you in. Please try again.');
    redirect('login.php');
}

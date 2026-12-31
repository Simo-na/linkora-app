<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
post_only();
verify_csrf();

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$phone = trim((string) ($_POST['phone'] ?? ''));
$role = (string) ($_POST['role'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$confirmation = (string) ($_POST['password_confirmation'] ?? '');

$_SESSION['register_old'] = compact('fullName', 'email', 'phone', 'role');

if (!in_array($role, ['customer', 'provider'], true) || $fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !validate_phone($phone)) {
    set_flash('error', 'Please provide a valid name, email, phone number and account type.');
    redirect('register.php');
}
if (!valid_password($password)) {
    set_flash('error', 'Your password must be at least 10 characters and include upper-case, lower-case, a number and a symbol.');
    redirect('register.php');
}
if (!hash_equals($password, $confirmation)) {
    set_flash('error', 'Password confirmation does not match.');
    redirect('register.php');
}

try {
    $pdo = db();
    $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->execute([$email]);
    if ($check->fetch()) {
        set_flash('error', 'An account with that email already exists.');
        redirect('register.php');
    }
    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO users (role, full_name, email, phone, password, status) VALUES (?, ?, ?, ?, ?, ?)');
    $insert->execute([$role, $fullName, $email, $phone, password_hash($password, PASSWORD_DEFAULT), 'active']);
    $userId = (int) $pdo->lastInsertId();
    if ($role === 'provider') {
        $profile = $pdo->prepare('INSERT INTO provider_profiles (user_id, business_name, location, verification_status) VALUES (?, ?, ?, ?)');
        $profile->execute([$userId, $fullName, 'Not set', 'pending']);
    }
    $pdo->commit();
    unset($_SESSION['register_old']);
    set_flash('success', 'Your account has been created. Please sign in.');
    redirect('login.php');
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Registration error: ' . $exception->getMessage());
    set_flash('error', 'We could not create your account. Please try again.');
    redirect('register.php');
}

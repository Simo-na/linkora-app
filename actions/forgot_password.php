<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
post_only(); verify_csrf();
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { set_flash('error', 'Enter a valid email address.'); redirect('forgot_password.php'); }
try {
    $pdo = db(); $query = $pdo->prepare('SELECT id FROM users WHERE email = ? AND status = ? LIMIT 1'); $query->execute([$email, 'active']); $user = $query->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $pdo->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')->execute([$user['id']]);
        $pdo->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))')->execute([$user['id'], hash('sha256', $token)]);
        $_SESSION['dev_reset_link'] = url('reset_password.php?token=' . urlencode($token));
    }
    set_flash('success', 'If that account exists, a reset link has been generated.'); redirect('forgot_password.php');
} catch (Throwable $exception) { error_log('Password reset request error: ' . $exception->getMessage()); set_flash('error', 'Unable to process the request.'); redirect('forgot_password.php'); }

<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
post_only(); verify_csrf();
$token = (string) ($_POST['token'] ?? ''); $password = (string) ($_POST['password'] ?? ''); $confirmation = (string) ($_POST['password_confirmation'] ?? '');
if (!preg_match('/^[a-f0-9]{64}$/', $token) || !valid_password($password) || !hash_equals($password, $confirmation)) { set_flash('error', 'Use a matching strong password and a valid reset link.'); redirect('reset_password.php?token=' . urlencode($token)); }
try {
    $pdo = db(); $pdo->beginTransaction(); $query = $pdo->prepare('SELECT id, user_id FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() FOR UPDATE'); $query->execute([hash('sha256', $token)]); $reset = $query->fetch();
    if (!$reset) { $pdo->rollBack(); set_flash('error', 'That reset link is invalid or has expired.'); redirect('forgot_password.php'); }
    $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $reset['user_id']]); $pdo->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ?')->execute([$reset['id']]); $pdo->commit(); unset($_SESSION['dev_reset_link']); set_flash('success', 'Your password has been updated. Please sign in.'); redirect('login.php');
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); } error_log('Password reset error: ' . $exception->getMessage()); set_flash('error', 'Unable to update your password.'); redirect('forgot_password.php'); }

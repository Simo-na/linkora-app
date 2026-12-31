<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
post_only(); verify_csrf();
$current = (string) ($_POST['current_password'] ?? ''); $new = (string) ($_POST['new_password'] ?? ''); $confirmation = (string) ($_POST['password_confirmation'] ?? '');
if (!$current || !valid_password($new) || !hash_equals($new, $confirmation)) { set_flash('error', 'Enter your current password and a matching strong new password.'); redirect('customer/settings.php'); }
try { $pdo = db(); $query = $pdo->prepare('SELECT password FROM users WHERE id = ? AND role = ?'); $query->execute([current_user()['id'], 'customer']); $hash = $query->fetchColumn(); if (!$hash || !password_verify($current, $hash)) { set_flash('error', 'Your current password is incorrect.'); redirect('customer/settings.php'); } $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), current_user()['id']]); session_regenerate_id(true); set_flash('success', 'Your password was updated.'); } catch (Throwable $exception) { error_log('Customer password update error: ' . $exception->getMessage()); set_flash('error', 'Unable to update your password.'); } redirect('customer/settings.php');

<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
post_only(); verify_csrf();
$fullName = trim((string) ($_POST['full_name'] ?? '')); $phone = trim((string) ($_POST['phone'] ?? ''));
if ($fullName === '' || mb_strlen($fullName) > 120 || !validate_phone($phone)) { set_flash('error', 'Please provide a valid name and phone number.'); redirect('customer/profile.php'); }
try { db()->prepare('UPDATE users SET full_name = ?, phone = ? WHERE id = ? AND role = ?')->execute([$fullName, $phone, current_user()['id'], 'customer']); $_SESSION['user']['full_name'] = $fullName; set_flash('success', 'Your profile has been updated.'); } catch (Throwable $exception) { error_log('Customer profile update error: ' . $exception->getMessage()); set_flash('error', 'Unable to update your profile.'); } redirect('customer/profile.php');

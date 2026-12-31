<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
post_only(); verify_csrf();
$operation = (string) ($_POST['operation'] ?? ''); $notificationId = filter_input(INPUT_POST, 'notification_id', FILTER_VALIDATE_INT);
try { $pdo = db(); if ($operation === 'all') { $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([current_user()['id']]); } elseif ($operation === 'one' && $notificationId) { $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?')->execute([$notificationId, current_user()['id']]); } else { throw new InvalidArgumentException('Invalid notification operation'); } set_flash('success', 'Notification status updated.'); } catch (Throwable $exception) { error_log('Notification update error: ' . $exception->getMessage()); set_flash('error', 'Unable to update notifications.'); }
redirect('customer/notifications.php');

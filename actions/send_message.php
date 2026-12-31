<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/chat.php';
post_only(); verify_csrf();
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
$body = trim((string) ($_POST['body'] ?? ''));
$returnTo = current_user()['role'] === 'provider' ? 'provider/messages.php?id=' . (int) $requestId : 'customer/messages.php?id=' . (int) $requestId;
if (!$requestId || $body === '' || mb_strlen($body) > 3000) { set_flash('error', 'Please enter a message of 1 to 3000 characters.'); redirect($returnTo); }
$request = chat_request((int) $requestId);
if (!$request || !chat_can_access($request, (int) current_user()['id'], (string) current_user()['role']) || current_user()['role'] === 'admin') { set_flash('error', 'You cannot send messages in this conversation.'); redirect(dashboard_path_for_role((string) current_user()['role'])); }
try {
    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO messages (request_id, sender_id, body) VALUES (?, ?, ?)')->execute([$requestId, current_user()['id'], $body]);
    create_notification(chat_recipient($request, (int) current_user()['id']), 'new_message', current_user()['full_name'] . ' sent you a message about ' . $request['service_name'] . '.', (int) $requestId);
    $pdo->commit();
    set_flash('success', 'Message sent.');
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); error_log('Send message error: ' . $exception->getMessage()); set_flash('error', 'Unable to send your message.'); }
redirect($returnTo);
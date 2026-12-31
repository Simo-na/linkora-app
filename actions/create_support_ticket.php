<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/support.php';
post_only();
verify_csrf();
$user = current_user();
$returnTo = $user['role'] === 'provider' ? 'provider/support.php' : 'customer/support.php';
$subject = trim((string) ($_POST['subject'] ?? ''));
$category = trim((string) ($_POST['category'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$requestId = filter_input(INPUT_POST, 'related_request_id', FILTER_VALIDATE_INT) ?: null;
$serviceId = filter_input(INPUT_POST, 'related_service_id', FILTER_VALIDATE_INT) ?: null;
if ($subject === '' || mb_strlen($subject) > 180 || !in_array($category, SUPPORT_CATEGORIES, true) || $message === '' || mb_strlen($message) > 5000) {
    set_flash('error', 'Enter a subject, valid category, and message.');
    redirect($returnTo);
}
try {
    $pdo = db();
    if ($requestId) {
        $query = $user['role'] === 'customer'
            ? $pdo->prepare('SELECT id FROM service_requests WHERE id=? AND customer_id=?')
            : $pdo->prepare('SELECT sr.id FROM service_requests sr JOIN provider_profiles pp ON pp.id=sr.provider_id WHERE sr.id=? AND pp.user_id=?');
        $query->execute([$requestId, $user['id']]);
        if (!$query->fetchColumn()) $requestId = null;
    }
    if ($serviceId) {
        $query = $user['role'] === 'customer'
            ? $pdo->prepare('SELECT s.id FROM services s JOIN service_requests sr ON sr.service_id=s.id WHERE s.id=? AND sr.customer_id=? LIMIT 1')
            : $pdo->prepare('SELECT s.id FROM services s JOIN provider_profiles pp ON pp.id=s.provider_id WHERE s.id=? AND pp.user_id=?');
        $query->execute([$serviceId, $user['id']]);
        if (!$query->fetchColumn()) $serviceId = null;
    }
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO support_tickets (user_id,subject,category,message,related_request_id,related_service_id) VALUES (?,?,?,?,?,?)')->execute([$user['id'], $subject, $category, $message, $requestId, $serviceId]);
    $ticketId = (int) $pdo->lastInsertId();
    $pdo->prepare('INSERT INTO support_messages (ticket_id,sender_id,body) VALUES (?,?,?)')->execute([$ticketId, $user['id'], $message]);
    $pdo->commit();
    set_flash('success', 'Support ticket #' . $ticketId . ' submitted.');
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Support ticket error: ' . $exception->getMessage());
    set_flash('error', 'Unable to submit your support ticket.');
}
redirect($returnTo);

<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
post_only(); verify_csrf();
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT); $reason = trim((string) ($_POST['cancellation_reason'] ?? ''));
if (!$requestId) { set_flash('error', 'Invalid service request.'); redirect('customer/my_requests.php'); }
try {
    $pdo = db(); $query = $pdo->prepare('SELECT sr.id, sr.status, pp.user_id, s.name FROM service_requests sr JOIN provider_profiles pp ON pp.id = sr.provider_id JOIN services s ON s.id = sr.service_id WHERE sr.id = ? AND sr.customer_id = ? LIMIT 1'); $query->execute([$requestId, current_user()['id']]); $request = $query->fetch();
    if (!$request || $request['status'] !== 'pending') { set_flash('error', 'Only pending requests can be cancelled.'); redirect('customer/my_requests.php'); }
    $pdo->beginTransaction(); $pdo->prepare("UPDATE service_requests SET status = 'cancelled', cancellation_reason = ? WHERE id = ?")->execute([$reason ?: 'Cancelled by customer', $requestId]); create_notification((int) $request['user_id'], 'request_cancelled', 'A customer cancelled the request for ' . $request['name'] . '.', $requestId); $pdo->commit(); set_flash('success', 'The service request has been cancelled.'); redirect('customer/request_details.php?id=' . $requestId);
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); error_log('Cancel request error: ' . $exception->getMessage()); set_flash('error', 'Unable to cancel this request.'); redirect('customer/my_requests.php'); }

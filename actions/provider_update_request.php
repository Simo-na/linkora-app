<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/provider_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
post_only(); verify_csrf();
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
$nextStatus = (string) ($_POST['status'] ?? '');
if ($nextStatus === 'completed') $nextStatus = 'awaiting_customer_confirmation';
if (!$requestId || !in_array($nextStatus, ['accepted', 'rejected', 'in_progress', 'awaiting_customer_confirmation'], true)) { set_flash('error', 'Invalid request update.'); redirect('provider/incoming_requests.php'); }
try {
	$pdo = db(); $pdo->beginTransaction();
	$query = $pdo->prepare('SELECT sr.*, s.name service_name FROM service_requests sr JOIN provider_profiles pp ON pp.id = sr.provider_id JOIN services s ON s.id = sr.service_id WHERE sr.id = ? AND pp.user_id = ? FOR UPDATE');
	$query->execute([$requestId, current_user()['id']]); $request = $query->fetch();
	$allowed = ['pending' => ['accepted', 'rejected'], 'accepted' => ['in_progress'], 'in_progress' => ['awaiting_customer_confirmation']];
	if (!$request || !in_array($nextStatus, $allowed[$request['status']] ?? [], true)) { $pdo->rollBack(); set_flash('error', 'That status transition is not allowed.'); redirect('provider/incoming_requests.php'); }
	if ($nextStatus === 'in_progress') { $payment = $pdo->prepare('SELECT status FROM payments WHERE request_id = ? FOR UPDATE'); $payment->execute([$requestId]); if ($payment->fetchColumn() !== 'paid_held') { $pdo->rollBack(); set_flash('error', 'The customer payment must be verified by Linkora before work can start.'); redirect('provider/request_details.php?id=' . $requestId); } }
	$pdo->prepare('UPDATE service_requests SET status = ? WHERE id = ?')->execute([$nextStatus, $requestId]);
	$messages = ['accepted' => 'Your request for ' . $request['service_name'] . ' was accepted. Please pay Linkora before work begins.', 'rejected' => 'Your request for ' . $request['service_name'] . ' was declined.', 'in_progress' => 'Work has started on your ' . $request['service_name'] . ' request.', 'awaiting_customer_confirmation' => 'The provider marked your ' . $request['service_name'] . ' work as complete. Please confirm the work to close this request.'];
	create_notification((int) $request['customer_id'], 'request_' . $nextStatus, $messages[$nextStatus], $requestId);
	$pdo->commit(); set_flash('success', $nextStatus === 'accepted' ? 'Request accepted. The customer can now pay Linkora.' : 'Request status updated to ' . status_label($nextStatus) . '.');
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); error_log('Provider request update error: ' . $exception->getMessage()); set_flash('error', 'Unable to update the request.'); }
redirect('provider/request_details.php?id=' . (int) $requestId);

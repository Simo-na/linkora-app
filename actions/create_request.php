<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
post_only(); verify_csrf();
$serviceId = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
$description = trim((string) ($_POST['description'] ?? ''));
$preferredDate = (string) ($_POST['preferred_date'] ?? '');
$preferredTime = (string) ($_POST['preferred_time'] ?? '');
$address = trim((string) ($_POST['address'] ?? ''));
$location = trim((string) ($_POST['location'] ?? ''));
$additionalInfo = trim((string) ($_POST['additional_info'] ?? ''));
if (!$serviceId || mb_strlen($description) < 10 || mb_strlen($description) > 3000 || !$address || !$location || !DateTime::createFromFormat('Y-m-d', $preferredDate) || $preferredDate < date('Y-m-d')) { set_flash('error', 'Please complete the request details with a valid future date.'); redirect('customer/request_service.php?service_id=' . (int) $serviceId); }
try {
    $pdo = db();
    $service = $pdo->prepare("SELECT s.id, s.name, s.provider_id, pp.user_id FROM services s JOIN provider_profiles pp ON pp.id = s.provider_id JOIN users u ON u.id = pp.user_id WHERE s.id = ? AND s.status = 'active' AND u.status = 'active' LIMIT 1");
    $service->execute([$serviceId]); $service = $service->fetch();
    if (!$service) { set_flash('error', 'That service is no longer available.'); redirect('customer/marketplace.php'); }
    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO service_requests (customer_id, provider_id, service_id, description, preferred_date, preferred_time, address, location, additional_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $insert->execute([current_user()['id'], $service['provider_id'], $service['id'], $description, $preferredDate, $preferredTime ?: null, $address, $location, $additionalInfo ?: null]);
    $requestId = (int) $pdo->lastInsertId();
    $pdo->prepare('INSERT INTO messages (request_id, sender_id, body) VALUES (?, ?, ?)')->execute([$requestId, current_user()['id'], $description]);
    create_notification((int) $service['user_id'], 'new_request', 'You have a new request for ' . $service['name'] . '.', $requestId);
    $pdo->commit(); set_flash('success', 'Your request was sent. The provider will be notified.'); redirect('customer/request_details.php?id=' . $requestId);
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); error_log('Create request error: ' . $exception->getMessage()); set_flash('error', 'We could not submit your request. Please try again.'); redirect('customer/marketplace.php'); }

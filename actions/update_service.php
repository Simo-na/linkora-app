<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/provider_auth.php';
post_only();
verify_csrf();
$serviceId = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
$name = trim((string) ($_POST['name'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
$pricingType = (string) ($_POST['pricing_type'] ?? '');
$location = trim((string) ($_POST['location'] ?? ''));
$status = (string) ($_POST['status'] ?? 'active');
if (!$serviceId || $name === '' || mb_strlen($description) < 10 || !$categoryId || $price === false || $price < 0 || !in_array($pricingType, ['fixed', 'hourly', 'negotiable', 'starting_from'], true) || !in_array($status, ['active', 'inactive'], true) || $location === '') {
    set_flash('error', 'Please provide complete, valid service details.');
    redirect('provider/services.php');
}
$imagePath = null;
try {
    $pdo = db();
    $existing = $pdo->prepare('SELECT s.service_image FROM services s JOIN provider_profiles pp ON pp.id=s.provider_id WHERE s.id=? AND pp.user_id=?');
    $existing->execute([$serviceId, current_user()['id']]);
    $oldImage = $existing->fetchColumn();
    if ($oldImage === false) { set_flash('error', 'Service not found.'); redirect('provider/services.php'); }
    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $imagePath = store_service_image($_FILES['service_image']);
    }
    $sql = 'UPDATE services s JOIN provider_profiles pp ON pp.id=s.provider_id SET s.category_id=?,s.name=?,s.description=?,s.price=?,s.pricing_type=?,s.location=?,s.status=?';
    $values = [$categoryId, $name, $description, $price, $pricingType, $location, $status];
    if ($imagePath) { $sql .= ',s.service_image=?'; $values[] = $imagePath; }
    $sql .= ' WHERE s.id=? AND pp.user_id=?'; $values[] = $serviceId; $values[] = current_user()['id'];
    $pdo->prepare($sql)->execute($values);
    if ($imagePath && $oldImage) @unlink((string) service_image_filename($oldImage));
    set_flash('success', 'Service updated.');
} catch (Throwable $exception) {
    if ($imagePath) @unlink((string) service_image_filename($imagePath));
    error_log('Update service error: ' . $exception->getMessage());
    set_flash('error', 'Unable to update this service.');
}
redirect('provider/services.php');

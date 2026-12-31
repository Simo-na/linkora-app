<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin_auth.php';
post_only();
verify_csrf();
$serviceId = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
if (!$serviceId) { set_flash('error', 'Invalid service.'); redirect('admin/services.php'); }
$imagePath = null;
try {
    $pdo = db();
    $query = $pdo->prepare('SELECT name, service_image FROM services WHERE id=?');
    $query->execute([$serviceId]);
    $service = $query->fetch();
    if (!$service) { set_flash('error', 'Service not found.'); redirect('admin/services.php'); }
    if (!isset($_FILES['service_image']) || $_FILES['service_image']['error'] === UPLOAD_ERR_NO_FILE) { set_flash('error', 'Choose a service image.'); redirect('admin/services.php'); }
    $imagePath = store_service_image($_FILES['service_image']);
    $pdo->prepare('UPDATE services SET service_image=? WHERE id=?')->execute([$imagePath, $serviceId]);
    if ($service['service_image']) @unlink((string) service_image_filename($service['service_image']));
    $pdo->prepare('INSERT INTO admin_activity_logs (admin_id,action,target_type,target_id,description) VALUES (?,?,?,?,?)')->execute([current_user()['id'], 'service_image_updated', 'service', $serviceId, 'Updated image for ' . $service['name'] . '.']);
    set_flash('success', 'Service image updated.');
} catch (Throwable $exception) {
    if ($imagePath) @unlink((string) service_image_filename($imagePath));
    error_log('Admin service image error: ' . $exception->getMessage());
    set_flash('error', 'Unable to update the service image.');
}
redirect('admin/services.php');

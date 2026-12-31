<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/provider_auth.php';
post_only();
verify_csrf();
$name = trim((string) ($_POST['name'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
$pricingType = (string) ($_POST['pricing_type'] ?? '');
$location = trim((string) ($_POST['location'] ?? ''));
if ($name === '' || mb_strlen($name) > 150 || mb_strlen($description) < 10 || mb_strlen($description) > 5000 || !$categoryId || $price === false || $price < 0 || !in_array($pricingType, ['fixed', 'hourly', 'negotiable', 'starting_from'], true) || $location === '') {
    set_flash('error', 'Please provide complete, valid service details.');
    redirect('provider/add_service.php');
}
$imagePath = null;
try {
    $pdo = db();
    $profile = $pdo->prepare('SELECT id FROM provider_profiles WHERE user_id=?');
    $profile->execute([current_user()['id']]);
    $providerId = $profile->fetchColumn();
    $category = $pdo->prepare("SELECT id FROM categories WHERE id=? AND status='active'");
    $category->execute([$categoryId]);
    if (!$providerId || !$category->fetch()) {
        set_flash('error', 'Select an active category and complete your provider profile.');
        redirect('provider/add_service.php');
    }
    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $imagePath = store_service_image($_FILES['service_image']);
    }
    $pdo->prepare('INSERT INTO services (provider_id,category_id,name,description,service_image,price,pricing_type,location) VALUES (?,?,?,?,?,?,?,?)')->execute([$providerId, $categoryId, $name, $description, $imagePath, $price, $pricingType, $location]);
    set_flash('success', 'Service published successfully.');
} catch (Throwable $exception) {
    if (!empty($imagePath)) @unlink((string) service_image_filename($imagePath));
    error_log('Add service error: ' . $exception->getMessage());
    set_flash('error', 'Unable to publish this service.');
}
redirect('provider/services.php');

<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/provider_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
$serviceId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$serviceId) redirect('provider/services.php');
$pdo = db();
$q = $pdo->prepare('SELECT s.* FROM services s JOIN provider_profiles pp ON pp.id=s.provider_id WHERE s.id=? AND pp.user_id=?');
$q->execute([$serviceId, current_user()['id']]);
$service = $q->fetch();
if (!$service) { set_flash('error', 'Service not found.'); redirect('provider/services.php'); }
$categories = $pdo->query("SELECT id,name FROM categories WHERE status='active' ORDER BY name")->fetchAll();
$pageTitle = 'Edit service';
$providerActive = 'services';
$flashes = pull_flashes();
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/provider_sidebar.php';
?>
<div class="page-heading"><div><p class="eyebrow">EDIT SERVICE</p><h1><?= e($service['name']) ?></h1><p>Changes become visible to customers immediately.</p></div></div>
<?php foreach ($flashes as $flash): ?><div class="alert error"><?= e($flash['message']) ?></div><?php endforeach; ?>
<section class="content-card"><form class="form-grid" method="post" enctype="multipart/form-data" action="<?= e(url('actions/update_service.php')) ?>">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="service_id" value="<?= $service['id'] ?>">
<label>Service name<input required name="name" maxlength="150" value="<?= e($service['name']) ?>"></label>
<label>Category<select required name="category_id"><?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>" <?= $category['id'] == $service['category_id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
<label class="full-width">Service description<textarea required name="description" minlength="10" maxlength="5000"><?= e($service['description']) ?></textarea></label>
<label>Price (XAF)<input required type="number" min="0" step="0.01" name="price" value="<?= e((string) $service['price']) ?>"></label>
<label>Pricing type<select name="pricing_type"><?php foreach (['fixed'=>'Fixed price','hourly'=>'Hourly','starting_from'=>'Starting from','negotiable'=>'Negotiable'] as $key => $label): ?><option value="<?= $key ?>" <?= $service['pricing_type'] === $key ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></label>
<label>Service location<input required name="location" maxlength="120" value="<?= e($service['location']) ?>"></label>
<label>Listing status<select name="status"><option value="active" <?= $service['status'] === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $service['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></label>
<label class="full-width">Replace service image<input type="file" name="service_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><small class="muted">Optional. JPG, JPEG, PNG or WEBP; maximum 5 MB.</small></label>
<div class="full-width"><button class="button" type="submit">Save service</button></div></form></section>
<?php require __DIR__ . '/../includes/provider_page_end.php'; require __DIR__ . '/../includes/footer.php'; ?>

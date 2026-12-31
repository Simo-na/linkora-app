<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/provider_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
$categories = db()->query("SELECT id,name FROM categories WHERE status='active' ORDER BY name")->fetchAll();
$profile = db()->prepare('SELECT location FROM provider_profiles WHERE user_id=?');
$profile->execute([current_user()['id']]);
$location = (string) $profile->fetchColumn();
$pageTitle = 'Add service';
$providerActive = 'services';
$flashes = pull_flashes();
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/provider_sidebar.php';
?>
<div class="page-heading"><div><p class="eyebrow">NEW SERVICE</p><h1>Publish a service.</h1><p>Clear details help customers make informed decisions.</p></div></div>
<?php foreach ($flashes as $flash): ?><div class="alert error"><?= e($flash['message']) ?></div><?php endforeach; ?>
<section class="content-card"><form class="form-grid" method="post" enctype="multipart/form-data" action="<?= e(url('actions/add_service.php')) ?>">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Service name<input required name="name" maxlength="150" placeholder="e.g. Emergency leak repair"></label>
<label>Category<select required name="category_id"><option value="">Choose category</option><?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>"><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
<label class="full-width">Service description<textarea required name="description" minlength="10" maxlength="5000" placeholder="Explain what is included, your process and any useful detail."></textarea></label>
<label>Price (XAF)<input required type="number" min="0" step="0.01" name="price"></label>
<label>Pricing type<select required name="pricing_type"><option value="fixed">Fixed price</option><option value="hourly">Hourly</option><option value="starting_from">Starting from</option><option value="negotiable">Negotiable</option></select></label>
<label class="full-width">Service location<input required name="location" maxlength="120" value="<?= e($location) ?>"></label>
<label class="full-width">Service image<input type="file" name="service_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><small class="muted">Optional. JPG, JPEG, PNG or WEBP; maximum 5 MB.</small></label>
<div class="full-width"><button class="button" type="submit">Publish service</button></div></form></section>
<?php require __DIR__ . '/../includes/provider_page_end.php'; require __DIR__ . '/../includes/footer.php'; ?>

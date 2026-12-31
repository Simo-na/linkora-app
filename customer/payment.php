<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/finance.php';
require_once __DIR__ . '/../includes/notifications.php';
$requestId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = db()->prepare("SELECT sr.id, sr.status, s.name service_name, s.price, pp.business_name FROM service_requests sr JOIN services s ON s.id = sr.service_id JOIN provider_profiles pp ON pp.id = sr.provider_id WHERE sr.id = ? AND sr.customer_id = ? AND sr.status = 'accepted'");
$query->execute([$requestId, current_user()['id']]); $request = $query->fetch();
if (!$request) { set_flash('error', 'Payment is only available for accepted requests.'); redirect('customer/my_requests.php'); }
$payment = payment_for_request((int) $requestId); if ($payment) { set_flash('error', 'This request already has a payment record.'); redirect('customer/request_details.php?id=' . (int) $requestId); }
$pageTitle = 'Payment'; $customerActive = 'requests'; $flashes = pull_flashes(); require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/customer_sidebar.php';
?>
<div class="page-heading"><div><p class="eyebrow">PAYMENT INTERFACE</p><h1>Choose a payment method.</h1><p>Payment gateway integration is coming soon. No payment is processed in this prototype.</p></div></div>
<?php foreach ($flashes as $flash): ?><div class="alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div><?php endforeach; ?>
<section class="content-card payment-summary"><p class="eyebrow">REQUEST #<?= (int) $request['id'] ?></p><h2><?= e($request['service_name']) ?></h2><p class="muted">Provider: <?= e($request['business_name']) ?></p><strong class="service-price-large"><?= money((int) round((float) $request['price'])) ?></strong></section>
<section class="payment-method-grid"><article class="payment-method-card"><img src="<?= e(url('assets/images/payment/mtn-mobile-money.svg')) ?>" alt="MTN Mobile Money"><div><h2>MTN Mobile Money</h2><p>Pay securely using MTN Mobile Money.</p><span class="status pending_verification">Coming soon</span></div></article><article class="payment-method-card"><img src="<?= e(url('assets/images/payment/orange-money.svg')) ?>" alt="Orange Money"><div><h2>Orange Money</h2><p>Pay using Orange Money.</p><span class="status pending_verification">Coming soon</span></div></article></section>
<section class="content-card payment-notice"><h2>Payment gateway not yet connected</h2><p>This page is ready for a future MTN Mobile Money or Orange Money integration. Do not enter PINs, passwords, card numbers, or other sensitive payment details here.</p><button class="button" type="button" disabled>Payment unavailable in prototype</button></section>
<?php require __DIR__ . '/../includes/customer_page_end.php'; require __DIR__ . '/../includes/footer.php'; ?>
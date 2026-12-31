<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
post_only();
verify_csrf();
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT) ?: 0;
set_flash('error', 'Payment gateway integration is not connected yet. No payment was processed.');
redirect('customer/payment.php?id=' . $requestId);
<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
require_once __DIR__ . '/../includes/finance.php';
post_only(); verify_csrf();
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
if (!$requestId) { set_flash('error', 'Invalid request.'); redirect('customer/my_requests.php'); }
try {
    $pdo = db(); $pdo->beginTransaction();
    $query = $pdo->prepare('SELECT sr.*, s.name service_name, pp.user_id provider_user_id, p.id payment_id, p.amount payment_amount, p.status payment_status FROM service_requests sr JOIN services s ON s.id = sr.service_id JOIN provider_profiles pp ON pp.id = sr.provider_id LEFT JOIN payments p ON p.request_id = sr.id WHERE sr.id = ? AND sr.customer_id = ? FOR UPDATE');
    $query->execute([$requestId, current_user()['id']]); $request = $query->fetch();
    if (!$request || $request['status'] !== 'awaiting_customer_confirmation' || $request['payment_status'] !== 'paid_held') { $pdo->rollBack(); set_flash('error', 'A verified held payment is required before confirmation.'); redirect('customer/my_requests.php'); }
    $commission = (int) round((int) $request['payment_amount'] * commission_percent($pdo) / 100);
    $providerShare = (int) $request['payment_amount'] - $commission;
    $walletQuery = $pdo->prepare('SELECT * FROM provider_wallets WHERE provider_id = ? FOR UPDATE'); $walletQuery->execute([$request['provider_id']]); $wallet = $walletQuery->fetch();
    if (!$wallet) { $pdo->prepare('INSERT INTO provider_wallets (provider_id) VALUES (?)')->execute([$request['provider_id']]); $walletId = (int) $pdo->lastInsertId(); } else $walletId = (int) $wallet['id'];
    $pdo->prepare("UPDATE payments SET status = 'released', updated_at = CURRENT_TIMESTAMP WHERE id = ?")->execute([$request['payment_id']]);
    $pdo->prepare("UPDATE provider_wallets SET pending_balance = pending_balance - ?, available_balance = available_balance + ?, total_earned = total_earned + ? WHERE id = ?")->execute([$providerShare, $providerShare, $providerShare, $walletId]);
    $pdo->prepare("INSERT INTO wallet_transactions (wallet_id, payment_id, type, amount, description) VALUES (?, ?, 'credit', ?, ?)")->execute([$walletId, $request['payment_id'], $providerShare, 'Released service earnings after customer confirmation']);
    $pdo->prepare("UPDATE service_requests SET status = 'completed' WHERE id = ?")->execute([$requestId]);
    create_notification((int) $request['provider_user_id'], 'request_completed', 'The customer confirmed the work for ' . $request['service_name'] . '.', $requestId);
    $pdo->commit(); set_flash('success', 'Work confirmed. This request is now completed.');
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); error_log('Confirm request error: ' . $exception->getMessage()); set_flash('error', 'Unable to confirm this request.'); }
redirect('customer/request_details.php?id=' . (int) $requestId);
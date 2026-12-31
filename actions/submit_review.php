<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/notifications.php';
post_only(); verify_csrf();
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT); $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT); $comment = trim((string) ($_POST['comment'] ?? ''));
if (!$requestId || !$rating || $rating < 1 || $rating > 5 || mb_strlen($comment) > 2000) { set_flash('error', 'Please select a rating and provide a valid review.'); redirect('customer/reviews.php'); }
try {
    $pdo = db(); $pdo->beginTransaction(); $query = $pdo->prepare("SELECT sr.id, sr.provider_id, pp.user_id, s.name FROM service_requests sr JOIN provider_profiles pp ON pp.id = sr.provider_id JOIN services s ON s.id = sr.service_id WHERE sr.id = ? AND sr.customer_id = ? AND sr.status = 'completed' FOR UPDATE"); $query->execute([$requestId, current_user()['id']]); $request = $query->fetch();
    if (!$request) { $pdo->rollBack(); set_flash('error', 'Only your completed requests can be reviewed.'); redirect('customer/reviews.php'); }
    $exists = $pdo->prepare('SELECT id FROM reviews WHERE request_id = ?'); $exists->execute([$requestId]); if ($exists->fetch()) { $pdo->rollBack(); set_flash('error', 'You have already reviewed this request.'); redirect('customer/reviews.php'); }
    $pdo->prepare('INSERT INTO reviews (request_id, customer_id, provider_id, rating, comment) VALUES (?, ?, ?, ?, ?)')->execute([$requestId, current_user()['id'], $request['provider_id'], $rating, $comment ?: null]); create_notification((int) $request['user_id'], 'new_review', 'You received a new ' . $rating . '-star review for ' . $request['name'] . '.', $requestId); $pdo->commit(); set_flash('success', 'Thank you. Your review is now visible on the provider profile.'); redirect('customer/reviews.php');
} catch (Throwable $exception) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); error_log('Review error: ' . $exception->getMessage()); set_flash('error', 'Unable to submit the review.'); redirect('customer/reviews.php'); }

<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/chat.php';
$userId = (int) current_user()['id'];
$requestId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$list = db()->prepare('SELECT sr.id, sr.status, s.name service_name, pp.business_name, (SELECT COUNT(*) FROM messages m WHERE m.request_id = sr.id AND m.sender_id <> ? AND m.is_read = 0) unread_count FROM service_requests sr JOIN services s ON s.id = sr.service_id JOIN provider_profiles pp ON pp.id = sr.provider_id WHERE sr.customer_id = ? ORDER BY sr.updated_at DESC');
$list->execute([$userId, $userId]);
$requests = $list->fetchAll();
$request = $requestId ? chat_request($requestId) : ($requests[0] ?? null);
if ($request && !chat_can_access($request, $userId, 'customer')) $request = null;
if ($request) {
    db()->prepare('UPDATE messages SET is_read = 1 WHERE request_id = ? AND sender_id <> ?')->execute([(int) $request['id'], $userId]);
    $messages = chat_messages((int) $request['id']);
}
$pageTitle = 'Messages'; $customerActive = 'messages'; $flashes = pull_flashes();
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/customer_sidebar.php';
?>
<div class="page-heading"><div><p class="eyebrow">CUSTOMER MESSAGES</p><h1>Conversations.</h1><p>Keep service questions and updates in one place.</p></div></div>
<?php foreach ($flashes as $flash): ?><div class="alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div><?php endforeach; ?>
<div class="message-layout"><section class="content-card message-list"><h2>Your requests</h2><?php foreach ($requests as $item): ?><a class="message-thread <?= $request && (int) $request['id'] === (int) $item['id'] ? 'active' : '' ?>" href="<?= e(url('customer/messages.php?id=' . $item['id'])) ?>"><strong><?= e($item['service_name']) ?></strong><span><?= e($item['business_name']) ?></span><?php if ($item['unread_count']): ?><b><?= (int) $item['unread_count'] ?></b><?php endif; ?></a><?php endforeach; ?><?php if (!$requests): ?><p class="muted">Your conversations will appear after you submit a request.</p><?php endif; ?></section>
<section class="content-card chat-panel"><?php if ($request): ?><div class="chat-heading"><div><p class="eyebrow">REQUEST #<?= (int) $request['id'] ?></p><h2><?= e($request['service_name']) ?></h2></div><span><?= e($request['business_name']) ?></span></div><div class="chat-messages"><?php foreach ($messages as $message): ?><div class="chat-message <?= (int) $message['sender_id'] === $userId ? 'mine' : '' ?>"><strong><?= e($message['sender_name']) ?></strong><p><?= nl2br(e($message['body'])) ?></p><small><?= e(date('M j, Y g:i A', strtotime($message['created_at']))) ?></small></div><?php endforeach; ?></div><form method="post" action="<?= e(url('actions/send_message.php')) ?>" class="chat-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>"><label for="body">Message</label><textarea id="body" name="body" maxlength="3000" required placeholder="Write a message to the provider..."></textarea><button class="button" type="submit"><i class="fa-solid fa-paper-plane"></i> Send message</button></form><?php else: ?><p class="muted">Select a request to view its conversation.</p><?php endif; ?></section></div>
<?php require __DIR__ . '/../includes/customer_page_end.php'; require __DIR__ . '/../includes/footer.php'; ?>
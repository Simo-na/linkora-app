<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/support.php';
post_only();
verify_csrf();
$ticketId = filter_input(INPUT_POST, 'ticket_id', FILTER_VALIDATE_INT);
$body = trim((string) ($_POST['body'] ?? ''));
$status = (string) ($_POST['status'] ?? '');
if (!$ticketId) { set_flash('error', 'Invalid support ticket.'); redirect('admin/support.php'); }
try {
    $pdo = db();
    $ticket = support_ticket($ticketId);
    if (!$ticket) { set_flash('error', 'Support ticket not found.'); redirect('admin/support.php'); }
    $pdo->beginTransaction();
    if ($body !== '') {
        if (mb_strlen($body) > 5000) throw new RuntimeException('Response is too long.');
        $pdo->prepare('INSERT INTO support_messages (ticket_id,sender_id,body) VALUES (?,?,?)')->execute([$ticketId, current_user()['id'], $body]);
    }
    if (in_array($status, SUPPORT_STATUSES, true)) {
        $pdo->prepare('UPDATE support_tickets SET status=?,assigned_admin_id=? WHERE id=?')->execute([$status, current_user()['id'], $ticketId]);
    }
    $pdo->commit();
    set_flash('success', 'Support ticket updated.');
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Admin support error: ' . $exception->getMessage());
    set_flash('error', 'Unable to update the support ticket.');
}
redirect('admin/support.php?id=' . $ticketId);

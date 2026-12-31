<?php
declare(strict_types=1);

const SUPPORT_CATEGORIES = ['Account', 'Service Request', 'Provider', 'Customer', 'Payment', 'GPS/Location', 'Messaging', 'Technical Problem', 'Report', 'Other'];
const SUPPORT_STATUSES = ['open', 'in_progress', 'resolved', 'closed'];

function support_tickets_for_user(int $userId): array
{
    $query = db()->prepare('SELECT t.*, (SELECT COUNT(*) FROM support_messages sm WHERE sm.ticket_id=t.id) reply_count FROM support_tickets t WHERE t.user_id=? ORDER BY t.updated_at DESC');
    $query->execute([$userId]);
    return $query->fetchAll();
}

function support_ticket(int $ticketId): ?array
{
    $query = db()->prepare('SELECT t.*, u.full_name, u.email FROM support_tickets t JOIN users u ON u.id=t.user_id WHERE t.id=?');
    $query->execute([$ticketId]);
    return $query->fetch() ?: null;
}

function support_messages(int $ticketId): array
{
    $query = db()->prepare('SELECT sm.*, u.full_name sender_name, u.role sender_role FROM support_messages sm JOIN users u ON u.id=sm.sender_id WHERE sm.ticket_id=? ORDER BY sm.created_at ASC, sm.id ASC');
    $query->execute([$ticketId]);
    return $query->fetchAll();
}

function support_can_access(array $ticket, int $userId, string $role): bool
{
    return $role === 'admin' || (int) $ticket['user_id'] === $userId;
}

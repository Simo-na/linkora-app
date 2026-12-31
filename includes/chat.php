<?php
declare(strict_types=1);

require_once __DIR__ . '/notifications.php';

function chat_request(int $requestId): ?array
{
    $query = db()->prepare('SELECT sr.id, sr.customer_id, sr.provider_id, sr.status, s.name service_name, cu.full_name customer_name, pp.business_name, pp.user_id provider_user_id FROM service_requests sr JOIN services s ON s.id = sr.service_id JOIN users cu ON cu.id = sr.customer_id JOIN provider_profiles pp ON pp.id = sr.provider_id WHERE sr.id = ?');
    $query->execute([$requestId]);
    return $query->fetch() ?: null;
}

function chat_messages(int $requestId): array
{
    $query = db()->prepare('SELECT m.*, u.full_name sender_name, u.role sender_role FROM messages m JOIN users u ON u.id = m.sender_id WHERE m.request_id = ? ORDER BY m.created_at ASC, m.id ASC');
    $query->execute([$requestId]);
    return $query->fetchAll();
}

function chat_can_access(array $request, int $userId, string $role): bool
{
    return $role === 'admin' || ($role === 'customer' && (int) $request['customer_id'] === $userId) || ($role === 'provider' && (int) $request['provider_user_id'] === $userId);
}

function chat_recipient(array $request, int $senderId): int
{
    return (int) $request['customer_id'] === $senderId ? (int) $request['provider_user_id'] : (int) $request['customer_id'];
}

<?php
declare(strict_types=1);

function unread_notification_count(int $userId): int
{
    $statement = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
    $statement->execute([$userId]);
    return (int) $statement->fetchColumn();
}

function create_notification(int $userId, string $type, string $message, ?int $requestId = null): void
{
    $statement = db()->prepare('INSERT INTO notifications (user_id, type, message, related_request_id) VALUES (?, ?, ?, ?)');
    $statement->execute([$userId, $type, $message, $requestId]);
}

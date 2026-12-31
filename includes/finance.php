<?php
declare(strict_types=1);

function commission_percent(PDO $pdo): float
{
    $value = $pdo->query("SELECT setting_value FROM platform_settings WHERE setting_key = 'commission_percent'")->fetchColumn();
    return max(0, min(100, (float) $value));
}

function payment_for_request(int $requestId): ?array
{
    $query = db()->prepare('SELECT p.*, s.name service_name, sr.customer_id, sr.provider_id, sr.status request_status, pp.business_name FROM payments p JOIN service_requests sr ON sr.id = p.request_id JOIN services s ON s.id = sr.service_id JOIN provider_profiles pp ON pp.id = sr.provider_id WHERE p.request_id = ?');
    $query->execute([$requestId]);
    return $query->fetch() ?: null;
}

function money(int $amount): string
{
    return number_format($amount, 0) . ' FCFA';
}

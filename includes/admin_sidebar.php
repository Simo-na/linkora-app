<?php
declare(strict_types=1);
$adminActive = $adminActive ?? '';
$adminLinks = [
    'dashboard' => ['Dashboard', 'fa-chart-pie', 'admin/dashboard.php'],
    'users' => ['All users', 'fa-users', 'admin/users.php'],
    'providers' => ['Providers', 'fa-user-check', 'admin/providers.php'],
    'customers' => ['Customers', 'fa-user-group', 'admin/customers.php'],
    'categories' => ['Categories', 'fa-tags', 'admin/categories.php'],
    'services' => ['Services', 'fa-briefcase', 'admin/services.php'],
    'requests' => ['Requests', 'fa-clipboard-list', 'admin/requests.php'],
    'messages' => ['Messages', 'fa-comments', 'admin/messages.php'],
    'finance' => ['Finance', 'fa-coins', 'admin/finance.php'],
    'reviews' => ['Reviews', 'fa-star', 'admin/reviews.php'],
    'reports' => ['Reports', 'fa-flag', 'admin/reports.php'],
    'support' => ['Support tickets', 'fa-life-ring', 'admin/support.php'],
    'notifications' => ['Notifications', 'fa-bell', 'admin/notifications.php'],
    'activity' => ['Activity logs', 'fa-clock-rotate-left', 'admin/activity_logs.php'],
    'settings' => ['Settings', 'fa-gear', 'admin/settings.php'],
];
?>
<div class="app-shell admin-shell container"><aside class="dashboard-sidebar admin-sidebar"><div class="sidebar-user"><span class="sidebar-avatar admin-avatar"><i class="fa-solid fa-shield-halved"></i></span><div><strong><?=e(current_user()['full_name'])?></strong><small>Administrator</small></div></div><nav class="sidebar-nav" aria-label="Administrator navigation"><?php foreach($adminLinks as $key=>[$label,$icon,$path]):?><a class="<?=$adminActive===$key?'active':''?>" href="<?=e(url($path))?>"><i class="fa-solid <?=e($icon)?>"></i><?=e($label)?></a><?php endforeach;?></nav></aside><section class="dashboard-content">
<?php if ($adminActive === 'dashboard'): require_once __DIR__ . '/finance.php'; $paymentTotal = (int) db()->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status IN ('paid_held', 'released')")->fetchColumn(); $commissionTotal = (int) db()->query("SELECT COALESCE(SUM(ROUND(p.amount * CAST(ps.setting_value AS DECIMAL(5,2)) / 100)), 0) FROM payments p JOIN platform_settings ps ON ps.setting_key = 'commission_percent' WHERE p.status = 'released'")->fetchColumn(); $payoutTotal = (int) db()->query("SELECT COALESCE(SUM(amount), 0) FROM withdrawals WHERE status IN ('approved', 'paid')")->fetchColumn(); $pendingPaymentTotal = (int) db()->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'pending_verification'")->fetchColumn(); ?>
<section class="admin-finance-summary"><h3>Finance snapshot</h3><p>Customer payments: <?= e(money($paymentTotal)) ?></p><p>Commission revenue: <?= e(money($commissionTotal)) ?></p><p>Provider payouts: <?= e(money($payoutTotal)) ?></p><p>Pending payments: <?= e(money($pendingPaymentTotal)) ?></p><a class="button admin-finance-link" href="<?= e(url('admin/finance.php')) ?>">Open finance</a></section>
<?php endif; ?>

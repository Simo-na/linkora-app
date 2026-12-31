<?php
declare(strict_types=1);
$customerActive = $customerActive ?? '';
$customerLinks = [
    'dashboard' => ['Dashboard', 'fa-grid-2', 'customer/dashboard.php'],
    'marketplace' => ['Marketplace', 'fa-magnifying-glass', 'customer/marketplace.php'],
    'providers' => ['Providers', 'fa-users', 'customer/providers.php'],
    'requests' => ['My requests', 'fa-clipboard-list', 'customer/my_requests.php'],
    'messages' => ['Messages', 'fa-comments', 'customer/messages.php'],
    'payments' => ['Payments', 'fa-credit-card', 'customer/payments.php'],
    'support' => ['Support', 'fa-circle-question', 'customer/support.php'],
    'favorites' => ['Saved items', 'fa-heart', 'customer/favorites.php'],
    'reviews' => ['My reviews', 'fa-star', 'customer/reviews.php'],
    'notifications' => ['Notifications', 'fa-bell', 'customer/notifications.php'],
    'profile' => ['My profile', 'fa-user', 'customer/profile.php'],
    'settings' => ['Settings', 'fa-gear', 'customer/settings.php'],
];
$customerNotificationCount = unread_notification_count((int) current_user()['id']);
?>
<div class="app-shell container">
    <aside class="dashboard-sidebar">
        <div class="sidebar-user"><span class="sidebar-avatar"><?= e(strtoupper(substr(current_user()['full_name'], 0, 1))) ?></span><div><strong><?= e(current_user()['full_name']) ?></strong><small>Customer account</small></div></div>
        <nav class="sidebar-nav" aria-label="Customer navigation">
            <?php foreach ($customerLinks as $key => [$label, $icon, $path]): ?><a class="<?= $customerActive === $key ? 'active' : '' ?>" href="<?= e(url($path)) ?>"><i class="fa-solid <?= e($icon) ?>"></i><?= e($label) ?><?php if ($key === 'notifications' && $customerNotificationCount): ?><b><?= $customerNotificationCount ?></b><?php endif; ?></a><?php endforeach; ?>
        </nav>
    </aside>
    <section class="dashboard-content">

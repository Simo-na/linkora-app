<?php
declare(strict_types=1);
$providerActive = $providerActive ?? '';
$providerLinks = [
    'dashboard' => ['Dashboard', 'fa-grid-2', 'provider/dashboard.php'],
    'profile' => ['My profile', 'fa-id-card', 'provider/profile.php'],
    'services' => ['My services', 'fa-briefcase', 'provider/services.php'],
    'requests' => ['Incoming requests', 'fa-inbox', 'provider/incoming_requests.php'],
    'messages' => ['Messages', 'fa-comments', 'provider/messages.php'],
    'availability' => ['Availability', 'fa-calendar-days', 'provider/availability.php'],
    'completed' => ['Completed jobs', 'fa-flag-checkered', 'provider/completed_jobs.php'],
    'wallet' => ['Earnings', 'fa-wallet', 'provider/wallet.php'],
    'support' => ['Support', 'fa-circle-question', 'provider/support.php'],
    'reviews' => ['Reviews', 'fa-star', 'provider/reviews.php'],
    'notifications' => ['Notifications', 'fa-bell', 'provider/notifications.php'],
    'settings' => ['Settings', 'fa-gear', 'provider/settings.php'],
];
$providerNotificationCount = unread_notification_count((int) current_user()['id']);
$providerUser = db()->prepare('SELECT profile_image FROM users WHERE id=?');
$providerUser->execute([current_user()['id']]);
$providerImage = profile_image_url($providerUser->fetchColumn() ?: null);
?>
<div class="app-shell container">
    <aside class="dashboard-sidebar">
        <div class="sidebar-user"><span class="sidebar-avatar"><?php if ($providerImage): ?><img src="<?= e($providerImage) ?>" alt="<?= e(current_user()['full_name']) ?> profile picture"><?php else: ?><?= e(strtoupper(substr(current_user()['full_name'], 0, 1))) ?><?php endif; ?></span><div><strong><?= e(current_user()['full_name']) ?></strong><small>Provider account</small></div></div>
        <nav class="sidebar-nav" aria-label="Provider navigation">
            <?php foreach ($providerLinks as $key => [$label, $icon, $path]): ?><a class="<?= $providerActive === $key ? 'active' : '' ?>" href="<?= e(url($path)) ?>"><i class="fa-solid <?= e($icon) ?>"></i><?= e($label) ?><?php if ($key === 'notifications' && $providerNotificationCount): ?><b><?= $providerNotificationCount ?></b><?php endif; ?></a><?php endforeach; ?>
        </nav>
    </aside>
    <section class="dashboard-content">

<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/customer_auth.php';
require_once __DIR__ . '/../includes/notifications.php';

$id = (int) current_user()['id'];
$pdo = db();

$counts = [
    'pending' => 0,
    'accepted' => 0,
    'in_progress' => 0,
    'completed' => 0,
    'cancelled' => 0,
];

$q = $pdo->prepare(
    'SELECT status, COUNT(*) total
     FROM service_requests
     WHERE customer_id = ?
     GROUP BY status'
);
$q->execute([$id]);

foreach ($q as $row) {
    $counts[$row['status']] = (int) $row['total'];
}

$requests = $pdo->prepare(
    'SELECT sr.*, s.name service_name, pp.business_name
     FROM service_requests sr
     JOIN services s ON s.id = sr.service_id
     JOIN provider_profiles pp ON pp.id = sr.provider_id
     WHERE sr.customer_id = ?
     ORDER BY sr.updated_at DESC
     LIMIT 5'
);
$requests->execute([$id]);
$requests = $requests->fetchAll();

$pageTitle = 'Customer dashboard';
$customerActive = 'dashboard';
$flashes = pull_flashes();

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/customer_sidebar.php';
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">CUSTOMER DASHBOARD</p>
        <h1>Hello, <?= e(explode(' ', current_user()['full_name'])[0]) ?>.</h1>
        <p>Manage your service requests and discover trusted professionals.</p>
    </div>
    <a class="button" href="<?= e(url('customer/marketplace.php')) ?>">
        <i class="fa-solid fa-magnifying-glass"></i>
        Find a service
    </a>
</div>

<?php foreach ($flashes as $flash): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endforeach; ?>

<div class="metric-grid">
    <article>
        <i class="fa-regular fa-clock"></i>
        <strong><?= $counts['pending'] ?></strong>
        <span>Pending</span>
    </article>
    <article>
        <i class="fa-solid fa-circle-check"></i>
        <strong><?= $counts['accepted'] + $counts['in_progress'] ?></strong>
        <span>Active requests</span>
    </article>
    <article>
        <i class="fa-solid fa-flag-checkered"></i>
        <strong><?= $counts['completed'] ?></strong>
        <span>Completed</span>
    </article>
    <article>
        <i class="fa-solid fa-ban"></i>
        <strong><?= $counts['cancelled'] ?></strong>
        <span>Cancelled</span>
    </article>
</div>

<div class="content-card">
    <div class="card-heading">
        <div>
            <h2>Recent requests</h2>
            <p>Stay up to date with your latest service activity.</p>
        </div>
        <a class="text-link" href="<?= e(url('customer/my_requests.php')) ?>">View all</a>
    </div>

    <?php if ($requests): ?>
        <div class="request-list">
            <?php foreach ($requests as $request): ?>
                <a class="request-row" href="<?= e(url('customer/request_details.php?id=' . $request['id'])) ?>">
                    <span class="request-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </span>
                    <span>
                        <strong><?= e($request['service_name']) ?></strong>
                        <small><?= e($request['business_name']) ?> · <?= e($request['preferred_date']) ?></small>
                    </span>
                    <span class="status <?= e($request['status']) ?>"><?= e(status_label($request['status'])) ?></span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-panel">
            <i class="fa-regular fa-clipboard"></i>
            <h3>No requests yet</h3>
            <p>When you request a service, you can track it here.</p>
            <a class="button button-small" href="<?= e(url('customer/marketplace.php')) ?>">Browse services</a>
        </div>
    <?php endif; ?>
</div>

<?php
require __DIR__ . '/../includes/customer_page_end.php';
require __DIR__ . '/../includes/footer.php';
?>

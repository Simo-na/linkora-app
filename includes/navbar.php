<?php
declare(strict_types=1);
?>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="logo" href="<?= e(url()) ?>" aria-label="Linkora home"><span class="logo-mark"><i class="fa-solid fa-link"></i></span>LINKORA</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation"><span class="sr-only">Open navigation</span><i class="fa-solid fa-bars"></i></button>
        <nav id="site-navigation" class="site-nav" aria-label="Main navigation">
            <a href="<?= e(url()) ?>">Home</a>
            <a href="<?= e(url('#services')) ?>">Services</a>
            <a href="<?= e(url('#how-it-works')) ?>">How it works</a>
            <a href="<?= e(url('#providers')) ?>">Providers</a>
            <a href="<?= e(url('#about')) ?>">About</a>
        </nav>
        <div class="nav-actions">
            <?php if ($user): ?>
                <a class="nav-user" href="<?= e(url(dashboard_path_for_role($user['role']))) ?>"><i class="fa-regular fa-circle-user"></i><?= e($user['full_name']) ?></a>
                <a class="button button-small button-outline" href="<?= e(url('logout.php')) ?>">Logout</a>
            <?php else: ?>
                <a class="login-link" href="<?= e(url('login.php')) ?>">Log in</a>
                <a class="button button-small" href="<?= e(url('register.php')) ?>">Get started <i class="fa-solid fa-arrow-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
</header>

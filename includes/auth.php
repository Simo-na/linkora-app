<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

if (empty($_SESSION['user']['id'])) {
    set_flash('error', 'Please sign in to continue.');
    redirect('login.php');
}

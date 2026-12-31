<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (current_user()['role'] !== 'customer') {
    set_flash('error', 'You do not have permission to access that page.');
    redirect(dashboard_path_for_role(current_user()['role']));
}

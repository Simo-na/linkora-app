<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
if (current_user()) { redirect(dashboard_path_for_role(current_user()['role'])); }
$flashes = pull_flashes();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in | LINKORA</title><link rel="stylesheet" href="<?= e(url('assets/css/auth.css')) ?>"></head><body><main class="auth-shell"><section class="auth-card"><a class="brand" href="<?= e(url()) ?>">LINKORA</a><p class="eyebrow">WELCOME BACK</p><h1>Sign in to your account</h1><?php foreach ($flashes as $flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endforeach; ?><form method="post" action="<?= e(url('actions/login.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address<input required type="email" name="email" autocomplete="email"></label><label>Password<input required type="password" name="password" autocomplete="current-password"></label><div class="form-row"><a href="<?= e(url('forgot_password.php')) ?>">Forgot password?</a></div><button type="submit">Sign in</button></form><p class="form-footnote">New to Linkora? <a href="<?= e(url('register.php')) ?>">Create an account</a></p></section></main></body></html>

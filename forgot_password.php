<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
$flashes = pull_flashes();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reset password | LINKORA</title><link rel="stylesheet" href="<?= e(url('assets/css/auth.css')) ?>"></head><body><main class="auth-shell"><section class="auth-card"><a class="brand" href="<?= e(url()) ?>">LINKORA</a><h1>Reset your password</h1><p>Enter your account email and we will generate a secure reset link for local development.</p><?php foreach ($flashes as $flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endforeach; ?><form method="post" action="<?= e(url('actions/forgot_password.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address<input required type="email" name="email" autocomplete="email"></label><button type="submit">Generate reset link</button></form><p class="form-footnote"><a href="<?= e(url('login.php')) ?>">Back to sign in</a></p></section></main></body></html>

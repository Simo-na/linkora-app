<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';
post_only(); verify_csrf();
$targetType = (string) ($_POST['target_type'] ?? ''); $targetId = filter_input(INPUT_POST, 'target_id', FILTER_VALIDATE_INT); $returnTo = (string) ($_POST['return_to'] ?? 'customer/favorites.php');
if (!$targetId || !in_array($targetType, ['provider', 'service'], true) || !preg_match('#^customer/[a-z_]+\.php(?:\?[^\s]*)?$#', $returnTo)) { set_flash('error', 'Invalid saved item request.'); redirect('customer/favorites.php'); }
try {
    $pdo = db(); $column = $targetType === 'provider' ? 'provider_id' : 'service_id'; $table = $targetType === 'provider' ? 'provider_profiles' : 'services';
    $exists = $pdo->prepare("SELECT id FROM {$table} WHERE id = ? LIMIT 1"); $exists->execute([$targetId]); if (!$exists->fetch()) { set_flash('error', 'That item is unavailable.'); redirect($returnTo); }
    $find = $pdo->prepare("SELECT id FROM favorites WHERE customer_id = ? AND {$column} = ? LIMIT 1"); $find->execute([current_user()['id'], $targetId]); $favorite = $find->fetch();
    if ($favorite) { $pdo->prepare('DELETE FROM favorites WHERE id = ?')->execute([$favorite['id']]); set_flash('success', 'Removed from your saved items.'); } else { $pdo->prepare("INSERT INTO favorites (customer_id, {$column}) VALUES (?, ?)")->execute([current_user()['id'], $targetId]); set_flash('success', 'Saved to your favorites.'); }
    redirect($returnTo);
} catch (Throwable $exception) { error_log('Favorite error: ' . $exception->getMessage()); set_flash('error', 'Unable to update saved items.'); redirect($returnTo); }

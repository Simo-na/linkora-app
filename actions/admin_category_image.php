<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin_auth.php';
post_only();
verify_csrf();
$categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
if (!$categoryId) {
    set_flash('error', 'Invalid category.');
    redirect('admin/categories.php');
}
$imagePath = null;
try {
    $pdo = db();
    $query = $pdo->prepare('SELECT name, category_image FROM categories WHERE id=?');
    $query->execute([$categoryId]);
    $category = $query->fetch();
    if (!$category) {
        set_flash('error', 'Category not found.');
        redirect('admin/categories.php');
    }
    if (!isset($_FILES['category_image']) || $_FILES['category_image']['error'] === UPLOAD_ERR_NO_FILE) {
        set_flash('error', 'Choose a category image.');
        redirect('admin/categories.php');
    }
    $imagePath = store_category_image($_FILES['category_image']);
    $pdo->prepare('UPDATE categories SET category_image=? WHERE id=?')->execute([$imagePath, $categoryId]);
    if ($category['category_image']) {
        @unlink((string) category_image_filename($category['category_image']));
    }
    $pdo->prepare('INSERT INTO admin_activity_logs (admin_id,action,target_type,target_id,description) VALUES (?,?,?,?,?)')->execute([current_user()['id'], 'category_image_updated', 'category', $categoryId, 'Updated image for ' . $category['name'] . '.']);
    set_flash('success', 'Category image updated.');
} catch (Throwable $exception) {
    if ($imagePath) {
        @unlink((string) category_image_filename($imagePath));
    }
    error_log('Category image error: ' . $exception->getMessage());
    set_flash('error', 'Unable to update the category image.');
}
redirect('admin/categories.php');

<?php
session_start();

require_once 'classes/Database.php';
require_once 'classes/Category.php';

$conn = (new Database())->connect();

$category = new Category($conn);
$categories = $category->getAll();
?>

<?php include 'layouts/header.php'; ?>

<h1 class="text-2xl text-center">Categories</h1>

<!-- Create Category -->
<form action="actions/create-category.php" method="post">
    <div class="flex gap-4">
        <input type="text" name="name" class="w-full border border-gray-300 p-2 rounded-lg" maxlength="100" placeholder="e.g. Food" autofocus required>
        <button type="submit" class="bg-zinc-800 text-white px-4 py-2 rounded-lg hover:bg-zinc-900" title="Save"><i class="fa-solid fa-plus"></i></button>
    </div>
    
    <!-- Generic Error Message -->
    <?php if(isset($_SESSION['error'])): ?>
    <p class="text-red-600 text-sm mt-1"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
</form>

<!-- Display Categories -->
<div class="space-y-2">
    <?php foreach ($categories as $category): ?>

    <div class="flex items-center justify-between gap-4">
        <span class="px-2 truncate">
            <?= htmlspecialchars($category['name']) ?>
        </span>

        <!-- Delete Category -->
        <form action="actions/delete-category.php" method="post">
            <button 
                type="submit" 
                name="id" 
                value="<?= $category['id'] ?>" 
                class="px-4 py-2 text-red-600 rounded-lg hover:bg-red-50" 
                title="Delete <?= $category['name'] ?>"
                onclick="return confirm('Delete this category?')">
                <i class="fa-regular fa-trash-can"></i>
            </button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'layouts/footer.php'; ?>
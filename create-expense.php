<?php
session_start();

require_once 'classes/Database.php';
require_once 'classes/Category.php';

$conn = (new Database())->connect();

$category = new Category($conn);
$categories = $category->getAll();
?>

<?php include 'layouts/header.php'; ?>

<h1 class="text-2xl text-center">New Expense</h1>

<!-- Generic Error Message -->
<?php if(isset($_SESSION['error'])): ?>
    <p class="text-center text-red-600 text-sm"><?= $_SESSION['error'] ?></p>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="actions/create-expense.php" method="post" class="space-y-2">
    <div>
        <label for="name" class="text-xs uppercase">Name</label>
        <input type="text" name="name" id="name" class="w-full p-2 border border-gray-300 rounded-lg" autofocus required>
    </div>
    <div>
        <label for="amount" class="text-xs uppercase">Amount ($)</label>
        <input type="number" name="amount" id="amount" class="w-full p-2 border border-gray-300 rounded-lg" step="0.01" required>
    </div>
    <div>
        <label for="date" class="text-xs uppercase">Date</label>
        <input type="date" name="date" id="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
    </div>
    <div>
        <label for="category" class="text-xs uppercase">Category</label>
        <select name="category_id" id="category" class="w-full h-[42px] p-2 border border-gray-300 rounded-lg" required>
            <option value="" hidden>Select category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="bg-zinc-800 text-white uppercase px-4 py-2 rounded-lg hover:bg-zinc-900 mt-6"><i class="fa-solid fa-plus"></i> Save</button>
</form>

<?php include 'layouts/footer.php'; ?>
<?php
session_start();

require_once 'classes/Database.php';
require_once 'classes/Category.php';
require_once 'classes/Expense.php';


$id = (int) ($_GET['id'] ?? 0);

$conn = (new Database())->connect();

$category = new Category($conn);
$categories = $category->getAll();

$expense = new Expense($conn);
$expense_data = $expense->get($id);

if (!$expense_data) {
    header('Location: ../spendly');
    exit;
}
?>
<?php include 'layouts/header.php'; ?>

<h1 class="text-2xl text-center">Edit Expense</h1>

<!-- Generic Error Message -->
<?php if(isset($_SESSION['error'])): ?>
    <p class="text-center text-red-600 text-sm"><?= $_SESSION['error'] ?></p>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="actions/update-expense.php" method="post" class="space-y-2">
    <input type="hidden" name="id" value="<?= (int) $expense_data['id'] ?>">
    <div>
        <label for="name" class="text-xs uppercase">Name</label>
        <input type="text" name="name" id="name" class="w-full p-2 border border-gray-300 rounded-lg" value="<?= htmlspecialchars($expense_data['name']) ?>" autofocus required>
    </div>
    <div>
        <label for="amount" class="text-xs uppercase">Amount ($)</label>
        <input type="number" name="amount" id="amount" class="w-full p-2 border border-gray-300 rounded-lg" step="0.01" value="<?= $expense_data['amount'] ?>" required>
    </div>
    <div>
        <label for="date" class="text-xs uppercase">Date</label>
        <input type="date" name="date" id="date" class="w-full p-2 border border-gray-300 rounded-lg" value="<?= $expense_data['date'] ?>" required>
    </div>
    <div>
        <label for="category" class="text-xs uppercase">Category</label>
        <select name="category_id" id="category" class="w-full p-2 border border-gray-300 rounded-lg" required>
            <option value="" hidden>Select category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>" 
                <?= $category['id'] == $expense_data['category_id'] ? 'selected' : '' ?>
                >
                    <?= $category['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="bg-zinc-800 text-white uppercase px-4 py-2 rounded-lg hover:bg-zinc-900 mt-6"><i class="fa-solid fa-check"></i> Update</button>
</form>

<?php include 'layouts/footer.php'; ?>
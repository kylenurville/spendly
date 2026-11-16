<?php
require_once 'classes/Database.php';
require_once 'classes/Expense.php';

$conn = (new Database())->connect();

$expense = new Expense($conn);
$expenses = $expense->getAll();
?>

<?php include "layouts/header.php"; ?>

<h1 class="text-2xl text-center">Expenses</h1>

<div>
    <a href="create-expense.php" class="text-sm uppercase hover:underline">
        <i class="fa-solid fa-plus"></i> New Expense
    </a>            
</div>

<!-- Display Expenses -->
<div class="w-full overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-zinc-100 text-zinc-500 uppercase text-xs">
            <tr>
                <th class="p-2">Date</th>
                <th class="p-2">Name</th>
                <th class="p-2">Amount</th>
                <th class="p-2">Category</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($expenses)):
                foreach ($expenses as $expense): ?>

                <tr>
                    <td class="p-2 whitespace-nowrap text-zinc-500"><?= date('Y M d', strtotime($expense['date'])) ?></td>
                    <td class="p-2"><?= $expense['name'] ?></td>
                    <td class="p-2">$<?= $expense['amount'] ?></td>
                    <td class="p-2 whitespace-nowrap">
                        <?php if($expense['category'] === null): ?>
                            <span class="bg-gray-400 text-white px-3 py-1 rounded-full text-xs">Uncategorized</span>
                        <?php else: ?>
                            <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-xs"><?= $expense['category'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="p-2 flex gap-2">
                        <a href="edit-expense.php?id=<?= $expense['id'] ?>" class="text-gray-500 p-2 rounded-md hover:bg-gray-100" title="Edit Expense">
                            <i class="fa-solid fa-pencil"></i>
                        </a>

                        <form action="actions/delete-expense.php" method="post">
                            <button 
                                type="submit" 
                                name="id" 
                                value="<?= $expense['id'] ?>" 
                                class="text-red-600 p-2 rounded-md hover:bg-red-50" title="Delete Expense"
                                onclick="return confirm('Delete this entry?')">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>

            <?php
                endforeach; 
            else:
            ?>

            <tr>
                <td colspan="5" class="p-2 text-center text-sm text-zinc-500 italic">
                    Your expenses will show up here.
                </td>
            </tr>

            <?php endif; ?>

        </tbody>
    </table>
</div>

<?php include "layouts/footer.php"; ?>
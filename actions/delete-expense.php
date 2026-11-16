<?php

require_once '../classes/Database.php';
require_once '../classes/Expense.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $conn = (new Database())->connect();
            $expense = new Expense($conn);

            $expense->delete($id);
        } catch (\Throwable $th) {
            error_log($th->getMessage());
        }
    }
}

header('Location: ../');
exit;
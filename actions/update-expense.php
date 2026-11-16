<?php
session_start();

require_once '../classes/Database.php';
require_once '../classes/Expense.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $amount = (float) ($_POST['amount'] ?? 0);
    $date = $_POST['date'] ?? '';
    $category_id = (int) ($_POST['category_id'] ?? 0);

    try {
        $conn = (new Database())->connect();
        $expense = new Expense($conn);

        if ($expense->update($id, $name, $amount, $date, $category_id)) {
            header('Location: ../');
            exit;
        }

        $_SESSION['error'] = "Please check your input and try again.";
        
        header("Location: ../edit-expense.php?id=$id");
        exit;

    } catch (\Throwable $th) {
        error_log($th->getMessage());
        $_SESSION['error'] = "Something went wrong. Please try again.";
    }
}

header("Location: ../");
exit;
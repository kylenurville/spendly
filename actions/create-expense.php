<?php
session_start();

require_once '../classes/Database.php';
require_once '../classes/Expense.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $amount = trim($_POST['amount'] ?? '');
    $date = $_POST['date'] ?? '';
    $category_id = (int) ($_POST['category_id'] ?? 0);

    try {
        $conn = (new Database())->connect();
        $expense = new Expense($conn);

        if ($expense->create($name, $amount, $date, $category_id)) {
            header('Location: ../');
            exit;
        }
        $_SESSION['error'] = "Please check your input and try again.";
    } catch (\Throwable $th) {
        error_log($th->getMessage());
        $_SESSION['error'] = "Something went wrong. Please try again.";
    }
}

header('Location: ../create-expense.php');
exit;
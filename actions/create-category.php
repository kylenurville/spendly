<?php
session_start();

require_once '../classes/Database.php';
require_once '../classes/Category.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    try {
        $conn = (new Database())->connect();
        $category = new Category($conn);

        if ($category->create($name)) {
            header('Location: ../categories.php');
            exit;
        }

        $_SESSION['error'] = "Please check your input and try again.";
    } catch (\Throwable $th) {
        error_log($th->getMessage());

        $_SESSION['error'] = "Something went wrong. Please try again.";
    }
}

header('Location: ../categories.php');
exit;
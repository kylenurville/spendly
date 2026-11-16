<?php

require_once '../classes/Database.php';
require_once '../classes/Category.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $conn = (new Database())->connect();
            $category = new Category($conn);

            $category->delete($id);
        } catch (\Throwable $th) {
            error_log($th->getMessage());
        }
    }
}

header('Location: ../categories.php');
exit;
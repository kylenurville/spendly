<?php

class Expense
{
    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function get(int $id): array|null
    {
        $sql = "SELECT * FROM expenses WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll(): array
    {
        $sql = "SELECT expenses.id as id,
                `date`, 
                expenses.name as `name`, 
                `amount`, 
                categories.name as `category` 
                FROM expenses
                LEFT JOIN categories
                ON categories.id = expenses.category_id
                ORDER BY `date`";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $name, float $amount, string $date, int $category_id): bool
    {
        if ($name === '' || mb_strlen($name) > 255 || $amount <= 0 || $amount > 99999999.99 || $category_id <= 0) {
            return false;
        }

        $sql = "INSERT INTO expenses (`name`, `amount`, `date`, `category_id`)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sdsi", $name, $amount, $date, $category_id);

        return $stmt->execute();
    }

    public function update(int $id, string $name, float $amount, string $date, int $category_id): bool
    {
        if ($id <= 0 || $name === '' || mb_strlen($name) > 255 || (float) $amount <= 0 || $amount > 99999999.99 || $category_id <= 0) {
            return false;
        }

        $sql = "UPDATE expenses 
                SET `name` = ?, `amount` = ?, `date` = ?, category_id = ?
                WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sdsii", $name, $amount, $date, $category_id, $id);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM expenses WHERE id = ?";
        $stmt = $this->conn->prepare($sql);    
        
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
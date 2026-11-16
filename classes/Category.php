<?php

class Category
{
    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function create(string $name): bool
    {
        // Validate; max 100
        if ($name === '' || mb_strlen($name) > 100) {
            return false;
        }

        $sql = "INSERT INTO categories (`name`)
                VALUES (?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $name);

        return $stmt->execute();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY name ASC";

        $result = $this->conn->query($sql);
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function delete(int $id): bool
    { 
        $sql = "DELETE FROM categories WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
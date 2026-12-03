<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class SearchModel
{
    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');
        if ($this->conn->connect_error) {
            throw new \Exception("Database connection failed: " . $this->conn->connect_error);
        }
    }
    public function searchProducts(string $query): array
    {
        $sql = /** @lang text */
            "SELECT * FROM Product WHERE title LIKE '%$query%' OR description LIKE '%$query%'";
        $result = $this->conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        return $products;
    }
    public function closeConnection(): void
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
//
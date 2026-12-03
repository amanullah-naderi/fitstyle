<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class MenModel
{
    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');
        if ($this->conn->connect_error) {
            throw new \Exception("Database connection failed: " . $this->conn->connect_error);
        }
    }
    public function getMenProducts(): array
    {
        $sql = /** @lang text */
            "SELECT * FROM Product WHERE Categorie = 'Men'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            throw new \Exception("Keine Produkte gefunden.");
        }
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $excluded_images = ["24.JPG", "5.JPG", "4.JPG"];
            $image_url = basename($row["url"]);
            if (!in_array($image_url, $excluded_images)) {
                $products[] = $row;
            }
        }
        return $products;
    }
    public function closeConnection()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
//
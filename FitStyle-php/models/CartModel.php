<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class CartModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');
        if ($this->conn->connect_error) {
            throw new \Exception("Database connection failed: " . $this->conn->connect_error);
        }
    }
    public function getCartItems(): array
    {
        $cartItems = [];
        try {
            $sql = /** @lang text */
                "SELECT id, title, image, price FROM cart_items";
            $result = $this->conn->query($sql);
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $cartItems[] = $row;
                }
            }
        } catch (\Exception $e) {
            throw new \Exception("Error fetching cart items: " . $e->getMessage());
        }
        return $cartItems;
    }
    public function closeConnection(): void
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
//
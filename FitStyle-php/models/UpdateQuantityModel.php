<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class UpdateQuantityModel
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function updateQuantity($productTitle): string
    {
        $stmt = $this->conn->prepare(/** @lang text */ "UPDATE product SET quantity = quantity - ? WHERE title = ?");
        $stmt->bind_param("s", $productTitle);
        if ($stmt->execute()) {
            $stmt->close();
            return "Quantity Successfully Updated.";
        } else {
            $stmt->close();
            return "Quantity Update Failed: " . $this->conn->error;
        }
    }
}
//
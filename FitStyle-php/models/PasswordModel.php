<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class PasswordModel
{
    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');
        if ($this->conn->connect_error) {
            throw new \Exception("Database connection failed: " . $this->conn->connect_error);
        }
    }
    public function encryptPasswords(): void
    {
        $sql = /** @lang text */
            "SELECT id, password FROM Account";
        $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $updateSql = /** @lang text */
                    "UPDATE Account SET hashed_password = ? WHERE id = ?";
                $stmt = $this->conn->prepare($updateSql);
                $hashedPassword = password_hash($row['password'], PASSWORD_DEFAULT);
                $stmt->bind_param("si", $hashedPassword, $row['id']);
                $stmt->execute();
            }
        } else {
            throw new \Exception("User Not Found");
        }
    }
    public function closeConnection(): void
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
//
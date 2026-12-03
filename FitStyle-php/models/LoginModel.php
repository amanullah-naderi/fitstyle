<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class LoginModel
{
    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');
        if ($this->conn->connect_error) {
            throw new \Exception("Database connection failed: " . $this->conn->connect_error);
        }
    }
    public function loginUser(string $username, string $password): bool
    {
        $query = /** @lang text */
            "SELECT * FROM Account WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $hashedPassword = $row["hashed_password"];
            if (password_verify($password, $hashedPassword)) {
                $_SESSION["username"] = $username;
                $queryRole = /** @lang text */
                    "SELECT role FROM Account WHERE username = ?";
                $stmtRole = $this->conn->prepare($queryRole);
                $stmtRole->bind_param("s", $username);
                $stmtRole->execute();
                $resultRole = $stmtRole->get_result();
                if ($resultRole->num_rows == 1) {
                    $rowRole = $resultRole->fetch_assoc();
                    $userRole = $rowRole["role"];
                    if ($userRole == "Admin") {
                        $_SESSION["admin"] = true;
                    }
                }
                $stmtRole->close();
                $stmt->close();
                return true;
            }
        }
        $stmt->close();
        return false;
    }
    public function closeConnection()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
//
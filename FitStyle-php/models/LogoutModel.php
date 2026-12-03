<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class LogoutModel
{
    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');
        if ($this->conn->connect_error) {
            throw new \Exception("Database connection failed: " . $this->conn->connect_error);
        }
    }
    public function logoutUser(): void
    {
        session_start();
        if (isset($_SESSION['username'])) {
            $username = $_SESSION['username'];
            session_destroy();
            $this->closeResources(); // Cleanup before redirection
            $this->redirectToLoginPage("User $username has successfully logged out. Thanks for using our services!");
        } else {
            if (isset($_SESSION['logout_alert']) && $_SESSION['logout_alert']) {
                $this->closeResources(); // Cleanup before redirection
                $this->redirectToLoginPage("You have successfully logged out. Thanks for using our services!");
            } else {
                header("Location: http://localhost/FitStyle_Dynamisch/index.php?page=Login&view=show");
            }
        }
    }
    public function closeResources(): void
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    private function redirectToLoginPage(string $message): void
    {
        echo "<script>
                alert('$message');
                window.location.href = 'http://localhost/FitStyle_Dynamisch/index.php?page=Login&view=show';
            </script>";
        exit;
    }
}
//
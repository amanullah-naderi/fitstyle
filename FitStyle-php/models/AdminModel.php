<?php
/*
FitStyle
*/
namespace app\models;
class AdminModel
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function deleteUser($deleteUsername): string
    {
        $deleteUserQuery = /** @lang text */
            "DELETE FROM Account WHERE username = ?";
        $stmt = $this->conn->prepare($deleteUserQuery);
        $stmt->bind_param("s", $deleteUsername);
        if ($stmt->execute()) {
            return "User deleted successfully.";
        } else {
            return "User deletion failed: " . $stmt->error;
        }
    }
    public function updateRole($changeRoleUsername, $newRole): string
    {
        $updateRoleQuery = /** @lang text */
            "UPDATE Account SET role = ? WHERE username = ?";
        $stmt = $this->conn->prepare($updateRoleQuery);
        $stmt->bind_param("ss", $newRole, $changeRoleUsername);
        if ($stmt->execute()) {
            return "Role updated successfully.";
        } else {
            return "Role update failed: " . $stmt->error;
        }
    }
    public function addUser($userData): string
    {
        $requiredFields = ["new_username", "new_password", "confirm_password", "firstname", "lastname", "street", "hnr", "postcode", "city", "email", "role"];
        foreach ($requiredFields as $field) {
            if (empty($userData[$field])) {
                return "Please fill out all required fields.";
            }
        }
        $new_username = mysqli_real_escape_string($this->conn, $userData["new_username"]);
        $new_password = mysqli_real_escape_string($this->conn, $userData["new_password"]);
        $confirm_password = mysqli_real_escape_string($this->conn, $userData["confirm_password"]);
        $firstname = mysqli_real_escape_string($this->conn, $userData["firstname"]);
        $lastname = mysqli_real_escape_string($this->conn, $userData["lastname"]);
        $street = mysqli_real_escape_string($this->conn, $userData["street"]);
        $hnr = mysqli_real_escape_string($this->conn, $userData["hnr"]);
        $postcode = mysqli_real_escape_string($this->conn, $userData["postcode"]);
        $city = mysqli_real_escape_string($this->conn, $userData["city"]);
        $email = mysqli_real_escape_string($this->conn, $userData["email"]);
        $role = mysqli_real_escape_string($this->conn, $userData["role"]);
        if ($new_password != $confirm_password) {
            return "The passwords don't match.";
        }
        $checkUsernameQuery = /** @lang text */
            "SELECT * FROM Account WHERE username = '$new_username'";
        $result = $this->conn->query($checkUsernameQuery);
        if ($result->num_rows > 0) {
            return "Username already exists.";
        } else {
            $hashedPassword = password_hash($new_password, PASSWORD_BCRYPT);
            $insertQuery = /** @lang text */
                "INSERT INTO Account (username, password, hashed_password, firstname, lastname, street, hnr, postcode, city, email, role) 
                    VALUES ('$new_username', '$new_password', '$hashedPassword', '$firstname', '$lastname', '$street', '$hnr', '$postcode', '$city', '$email', '$role')";
            if ($this->conn->query($insertQuery)) {
                return "User added successfully.";
            } else {
                return "User addition failed: " . $this->conn->error;
            }
        }
    }
    public function getAllUsers()
    {
        $userQuery = /** @lang text */
            "SELECT * FROM Account";
        $userResult = $this->conn->query($userQuery);
        return $userResult->fetch_all(MYSQLI_ASSOC);
    }
    public function getAllFeedback()
    {
        $feedbackQuery = /** @lang text */
            "SELECT * FROM Contact";
        $feedbackResult = $this->conn->query($feedbackQuery);
        return $feedbackResult->fetch_all(MYSQLI_ASSOC);
    }
    public function getLastErrorMessage()
    {
        return $this->conn->error;
    }
    public function getConnection()
    {
        return $this->conn;
    }
}
//
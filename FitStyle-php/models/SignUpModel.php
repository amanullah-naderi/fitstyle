<?php
/*
FitStyle
*/
namespace app\models;

class SignUpModel
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function signUpUser($new_username, $new_password, $confirm_password, $firstname, $lastname, $street, $hnr, $postcode, $city, $email, $role)
    {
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
            if ($this->conn->query($insertQuery) === TRUE) {
                echo "<script>alert('Sign Up Successful.'); 
                        window.location = 'http://localhost/FitStyle_Dynamisch/index.php?page=Login&view=show';</script>";
                exit;
            } else {
                return "Sign Up Failed: " . $this->conn->error;
            }
        }
    }
}
//
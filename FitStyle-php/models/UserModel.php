<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class UserModel
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function getUserData($username)
    {
        $selectDataQuery = /** @lang text */
            "SELECT * FROM Account WHERE username = ?";
        $stmt = $this->conn->prepare($selectDataQuery);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        return ($result->num_rows > 0) ? $result->fetch_assoc() : null;
    }
    public function updateUserData($username, $newStreet, $newHnr, $newPostcode, $newCity, $newEmail)
    {
        $updateDataQuery = /** @lang text */
            "UPDATE Account SET street=?, hnr=?, postcode=?, city=?, email=? WHERE username=?";
        $stmt = $this->conn->prepare($updateDataQuery);
        $stmt->bind_param("ssssss", $newStreet, $newHnr, $newPostcode, $newCity, $newEmail, $username);
        return $stmt->execute();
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
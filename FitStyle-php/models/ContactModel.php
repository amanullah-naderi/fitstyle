<?php
/*
FitStyle
*/
namespace app\models;
use mysqli;

class ContactModel
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function saveContactData($name, $email, $message): string
    {
        try {
            if ($this->conn->connect_error) {
                throw new \Exception("Database Connection Failed: " . $this->conn->connect_error);
            }
            $sql = /** @lang text */
                "INSERT INTO Contact (name, email, message) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $message);
            if ($stmt->execute()) {
                $stmt->close();
                $recipient = "FitStyle@fh-erfurt.de";
                $subject = "Contact request from $name";
                $mailMessage = "Name: $name\nE-Mail: $email\nMessage:\n$message";
                $header = "From: $email";
                if (mail($recipient, $subject, $mailMessage, $header)) {
                    return "Message has been sent successfully";
                } else {
                    return "Sending E-Mail Failed";
                }
            } else {
                throw new \Exception("Message send failed: " . $this->conn->error);
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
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
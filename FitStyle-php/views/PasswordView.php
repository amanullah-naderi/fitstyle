<?php
/*
FitStyle
*/
namespace app\views;
use app\models\PasswordModel;

class PasswordView
{
    public function show(): void
    {
        try {
            $model = new PasswordModel();
            $model->encryptPasswords();
            echo "Password Encryption Successful.";
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        } finally {
            if (isset($model)) {
                $model->closeConnection();
            }
        }
    }
}
//
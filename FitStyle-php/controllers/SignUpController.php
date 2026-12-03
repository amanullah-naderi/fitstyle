<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "models/SignUpModel.php";
use app\models\SignUpModel;
use app\views\SignUpView;

class SignUpController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new SignUpModel($conn);
    }

    public function actionShow(): void
    {
        $view = new SignUpView();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $message = $this->model->signUpUser(
                $_POST["new_username"],
                $_POST["new_password"],
                $_POST["confirm_password"],
                $_POST["firstname"],
                $_POST["lastname"],
                $_POST["street"],
                $_POST["hnr"],
                $_POST["postcode"],
                $_POST["city"],
                $_POST["email"],
                $_POST["role"]
            );
            $view->show($message);
        } else {
            $view->show();
        }
    }
}
//

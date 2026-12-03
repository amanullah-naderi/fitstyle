<?php
/*
FitStyle
*/
namespace app\controllers;
use app\models\UserModel;
use app\views\UserView;

class UserController
{
    private UserModel $model;
    private UserView $view;
    public function __construct($conn)
    {
        $this->model = new UserModel($conn);
        $this->view = new UserView();
    }
    public function actionShow(): void
    {
        $loggedInUsername = $_SESSION['username'];
        $userData = $this->model->getUserData($loggedInUsername);
        $this->view->show($userData);
    }
    public function actionChangeData(): void
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $changeDataUsername = $_POST['change_data_username'];
            $newStreet = $_POST['new_street'];
            $newHnr = $_POST['new_hnr'];
            $newPostcode = $_POST['new_postcode'];
            $newCity = $_POST['new_city'];
            $newEmail = $_POST['new_email'];
            $updateResult = $this->model->updateUserData($changeDataUsername, $newStreet, $newHnr, $newPostcode, $newCity, $newEmail);
            if ($updateResult) {
                echo "<script>alert('Data Change Successful.'); 
                      window.location = 'http://localhost/FitStyle_Dynamisch/index.php?page=User&view=show';</script>";
            } else {
                echo "<script>alert('Data Change Failed: " . $this->model->getLastErrorMessage() . "'); 
                      window.location = 'http://localhost/FitStyle_Dynamisch/index.php?page=User&view=show';</script>";
            }
            exit;
        }
    }
    public function getConnection(): \mysqli
    {
        return $this->model->getConnection();
    }
}
//
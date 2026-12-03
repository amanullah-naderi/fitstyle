<?php
/*
FitStyle
*/
namespace app\controllers;
use app\models\AdminModel;
use app\views\AdminView;

class AdminController
{
    private AdminModel $model;
    private AdminView $view;

    public function __construct($conn)
    {
        $this->model = new AdminModel($conn);
        $this->view = new AdminView();
    }
    public function actionShow(): void
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (isset($_POST['delete_username'])) {
                $deleteUsername = $_POST['delete_username'];
                $deleteResult = $this->model->deleteUser($deleteUsername);
                echo "<script>alert('" . $deleteResult . "'); 
              window.location = 'http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show';</script>";
                exit;
            } elseif (isset($_POST['change_role_username']) && isset($_POST['new_role'])) {
                $changeRoleUsername = $_POST['change_role_username'];
                $newRole = $_POST['new_role'];
                $updateResult = $this->model->updateRole($changeRoleUsername, $newRole);
                echo "<script>alert('" . $updateResult . "'); 
              window.location = 'http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show';</script>";
                exit;
            } elseif (isset($_POST['new_username'])) {
                $addUserResult = $this->model->addUser($_POST);
                echo "<script>alert('" . $addUserResult . "'); 
              window.location = 'http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show';</script>";
                exit;
            } else {
                echo "Ungültige Anfrage";
            }
        }
        $userData = $this->model->getAllUsers();
        $feedbackData = $this->model->getAllFeedback();
        $this->view->show($userData, $feedbackData);
    }
    public function getConnection(): \mysqli
    {
        return $this->model->getConnection();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/LoginView.php";

class LoginController
{
    public function actionShow(): void
    {
        $view = new \app\views\LoginView();
        $view->show();
    }
}
//
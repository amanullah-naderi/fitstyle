<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/PasswordView.php";

class PasswordController
{
    public function actionShow(): void
    {
        $view = new \app\views\PasswordView();
        $view->show();
    }
}
//
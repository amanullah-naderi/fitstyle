<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/LogoutView.php";

class LogoutController
{
    public function actionShow(): void
    {
        $view = new \app\views\LogoutView();
        $view->show();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/HeaderView.php";
class HeaderController
{
    function actionShow(): void
    {
        $view = new \app\views\HeaderView();
        $view->show();
    }
}
//
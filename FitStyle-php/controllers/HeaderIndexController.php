<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/HeaderIndexView.php";
class HeaderIndexController
{
    function actionShow(): void
    {
        $view = new \app\views\HeaderIndexView();
        $view->show();
    }
}
//
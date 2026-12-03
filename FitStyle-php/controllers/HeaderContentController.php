<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/HeaderContentView.php";
class HeaderContentController
{
    function actionShow(): void
    {
        $view = new \app\views\HeaderContentView();
        $view->show();
    }
}
//
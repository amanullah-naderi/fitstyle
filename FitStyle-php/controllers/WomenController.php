<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/WomenView.php";

class WomenController
{
    function actionShow(): void
    {
        $view = new \app\views\WomenView();
        $view->show();
    }
}
//
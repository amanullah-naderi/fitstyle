<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/AboutView.php";
class AboutController
{
    function actionShow(): void
    {
        $view = new \app\views\AboutView();
        $view->show();
    }
}
//
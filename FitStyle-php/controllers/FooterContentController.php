<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/FooterContentView.php";
class FooterContentController
{
    function actionShow(): void
    {
        $view = new \app\views\FooterContentView();
        $view->show();
    }
}
//
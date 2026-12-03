<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/SlideShowView.php";
class SlideShowController
{
    function actionShow(): void
    {
        $view = new \app\views\SlideShowView();
        $view->show();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;

require_once "views/IndexView.php";

class IndexController
{
    public function actionShow(): void
    {
        $view = new \app\views\IndexView();
        $view->show();
    }
}

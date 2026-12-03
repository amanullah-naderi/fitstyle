<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/MenView.php";

class MenController
{
    public function actionShow(): void
    {
        $view = new \app\views\MenView();
        $view->show();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/DetailsView.php";

class DetailsController
{
    public function actionShow(): void
    {
        $view = new \app\views\DetailsView();
        $view->show();
    }
}
//
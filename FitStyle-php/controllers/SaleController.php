<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/SaleView.php";

class SaleController
{
    public function actionShow(): void
    {
        $view = new \app\views\SaleView();
        $view->show();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/ProductDownView.php";
class ProductDownController
{
    function actionShow(): void
    {
        $view = new \app\views\ProductDownView();
        $view->show();
    }
}
//
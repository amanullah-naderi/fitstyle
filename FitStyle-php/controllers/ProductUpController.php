<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/ProductUpView.php";
class ProductUpController
{
    function actionShow(): void
    {
        $view = new \app\views\ProductUpView();
        $view->show();
    }
}
//
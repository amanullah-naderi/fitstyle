<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/CartView.php";
class CartController
{
    function actionShow(): void
    {
        $view = new \app\views\CartView();
        $view->show();
    }
}
//
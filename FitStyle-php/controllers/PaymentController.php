<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/PaymentView.php";
class PaymentController
{
    function actionShow(): void
    {
        $view = new \app\views\PaymentView();
        $view->show();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/jsHeaderView.php";
class jsHeaderController
{
    function actionShow(): void
    {
        $view = new \app\views\jsHeaderView();
        $view->show();
    }
}
//
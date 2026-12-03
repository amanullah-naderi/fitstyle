<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/ImprintView.php";
class ImprintController
{
    function actionShow(): void
    {
        $view = new \app\views\ImprintView();
        $view->show();
    }
}
//
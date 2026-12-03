<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/PrivacyView.php";
class PrivacyController
{
    function actionShow(): void
    {
        $view = new \app\views\PrivacyView();
        $view->show();
    }
}
//
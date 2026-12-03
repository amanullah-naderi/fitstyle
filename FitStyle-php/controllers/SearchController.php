<?php
/*
FitStyle
*/
namespace app\controllers;
require_once "views/SearchView.php";

class SearchController
{
    public function actionShow(): void
    {
        $view = new \app\views\SearchView();
        $view->show();
    }
}
//
<?php
/*
FitStyle
*/
namespace app\controllers;
use app\views\ContactView;

class ContactController
{
    public function actionShow(): void
    {
        $view = new ContactView();
        $view->show();
    }
}
//
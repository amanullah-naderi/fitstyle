<?php
/*
FitStyle
*/
namespace app\controllers;

class pagesController extends \app\core\Controller
{
    public function actionError()
    {
        $error = $_GET['error'] ?? 404;
        $this->_params['errorCode'] = $error;
    }
}
//
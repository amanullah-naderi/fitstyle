<?php
/*
FitStyle
*/
namespace app\controllers;
use app\models\UpdateQuantityModel;

require_once "views/UpdateQuantityView.php";
require_once "models/UpdateQuantityModel.php";

class UpdateQuantityController
{
    private UpdateQuantityModel $model;

    public function __construct($conn)
    {
        $this->model = new UpdateQuantityModel($conn);
    }
    public function actionShow(): void
    {
        $view = new \app\views\UpdateQuantityView();
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $productTitle = $_POST["product_title"];
            $message = $this->model->updateQuantity($productTitle);
            $view->show($message);
        } else {
            $view->show();
        }
    }
}
//
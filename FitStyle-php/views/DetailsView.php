<?php
/*
FitStyle
*/
namespace app\views;
use app\models\DetailsModel;

class DetailsView
{
    public function show(): void
    {
        require 'HeaderContentView.php';
        $view = new HeaderContentView();
        $view->show();
        $title = "Details";
        require "HeaderView.php";
        $view = new HeaderView();
        $view->show($title);
        try {
            $model = new DetailsModel();
            $products = $model->getAllProducts();
            if (!empty($products)) {
                $this->renderProductDetails($products);
            } else {
                echo "Keine Produkte gefunden.";
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        } finally {
            if (isset($model)) {
                $model->closeConnection();
            }
        }
        require 'FooterContentView.php';
        $view = new FooterContentView();
        $view->show();
        require 'jsHeaderView.php';
        $view = new jsHeaderView();
        $view->show();
    }
    private function renderProductDetails(array $products): void
    {
        echo '<main class="details">';
        foreach ($products as $row) {
            echo '<div id="' . $row["id"] . '" class="product-details">';
            echo '    <img src="views/img/' . basename($row["urlDetails"]) . '" alt="' . $row["title"] . '" style="border-radius: 90px;">';
            echo '    <p>Desription: ' . $row["description"] . '</p>';
            echo '    <h2>' . $row["title"] . '</h2>';
            echo '    <p style="font-size: 24px;">Preis: $' . $row["price"] . '</p>';
            echo '    <label style="font-size: 24px;" class="size-details" for="size">Size</label>';
            echo '    <select class="size" style="font-size: 20px; background-color: #007BFF; color: white" >';
            echo '        <option value="small">S</option>';
            echo '        <option value="medium">M</option>';
            echo '        <option value="large">L</option>';
            echo '    </select>';
            echo '    <label style="font-size: 24px;" class="color-details" for="color">Color</label>';
            echo '    <select class="color" style="font-size: 20px; background-color: #007BFF; color: white">';
            echo '        <option value="red">Red</option>';
            echo '        <option value="blue">Blue</option>';
            echo '        <option value="green">Green</option>';
            echo '    </select><br><br>';
            echo '    <button class="cart-button">Add to Cart</button>';
            echo '    <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Payment&view=show#"><button class="details-button">Checkout</button></a>';
            echo '</div>';
        }
        echo '</main>';
    }
}
//
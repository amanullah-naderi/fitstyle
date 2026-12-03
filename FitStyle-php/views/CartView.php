<?php
/*
FitStyle
*/
namespace app\views;
use app\models\CartModel;

class CartView
{
    public function show(): void
    {
        require 'HeaderContentView.php';

        $view = new HeaderContentView();
        $view->show();

        $title = "Shopping-Cart";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);
        ?>

        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">SHOPPING-CART</h3>

        <div id="cart-container">
            <div id="cart-items">
                <?php
                try {
                    $model = new CartModel();
                    $cartItems = $model->getCartItems();

                    foreach ($cartItems as $item) {
                        echo '<div class="cart-item">';
                        echo '<img src="' . $item['image'] . '" alt="' . $item['title'] . '">';
                        echo '<p>' . $item['title'] . '</p>';
                        echo '<button class="remove-button">Remove</button>';
                        echo '</div>';
                    }
                } catch (\Exception $e) {
                    echo "Error: " . $e->getMessage();
                } finally {
                    if (isset($model)) {
                        $model->closeConnection();
                    }
                }
                ?>
                <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Payment&view=show#"><button class="details-button">Checkout</button></a>
            </div>
        </div>

        <?php
        require 'FooterContentView.php';

        $view = new FooterContentView();
        $view->show();

        require 'jsHeaderView.php';

        $view = new jsHeaderView();
        $view->show();
    }
}
//
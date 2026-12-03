<?php
/*
FitStyle
*/
namespace app\views;

class UpdateQuantityView
{
    public function show(): void
    {
        require 'HeaderContentView.php';
        $headerView = new HeaderContentView();
        $headerView->show();
        $title = "Administrator";
        require "HeaderView.php";
        $headerView = new HeaderView();
        $headerView->show($title);
        echo <<<UPDATE_QUANTITY
        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center; margin-top: 20px;">Update Quantity</h3>
        <div id="update-quantity" style="display: flex; justify-content: center; align-items: center; height: 20vh;">
            <form class="update-quantity" action="http://localhost/FitStyle_Dynamisch/index.php?page=UpdateQuantity&view=show" method="post" style="text-align: center;">
                <label for="product_title">Product Title:</label>
                <input type="text" id="product_title" name="product_title" required><br><br>
                <input type="submit" value="Update Quantity">
            </form>
        </div>
        UPDATE_QUANTITY;
        require 'FooterContentView.php';
        $footerView = new FooterContentView();
        $footerView->show();
        require 'jsHeaderView.php';
        $jsView = new jsHeaderView();
        $jsView->show();
    }
}
//
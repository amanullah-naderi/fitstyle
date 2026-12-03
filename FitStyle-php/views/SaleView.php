<?php
/*
FitStyle
*/
namespace app\views;
use app\models\SaleModel;
use mysqli;
class SaleView
{
    public function show(): void
    {
        require 'HeaderContentView.php';
        $view = new HeaderContentView();
        $view->show();
        $title = "Sale";
        require "HeaderView.php";
        $headerView = new HeaderView();
        $headerView->show($title);
        try {
            $saleModel = new SaleModel();
            $products = $saleModel->getSaleProducts();
            if (!empty($products)) {
                ?>
                <section class="text-link">
                    <div>
                        <?php foreach ($products as $row): ?>
                            <div class="responsive">
                                <div class="gallery">
                                    <a target="_blank" href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#<?= $row["id"] ?>">
                                        <img src="views/img/<?= basename($row["url"]) ?>" alt="<?= $row["title"] ?>" width="300" height="200" style="border-radius: 60px;">
                                        <div class="desc">
                                            <p><?= $row["title"] ?></p>
                                            <p style="color: red; font-size: 18px; font-weight: bold;">Preis: $<?= $row["price"] ?></p>
                                        </div>
                                    </a>
                                    <div class="button-container">
                                        <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#<?= $row["id"] ?>" class="details-button" style="border-radius: 60px; text-decoration: none; font-family: sans-serif; font-size: 14px;">Details</a>
                                        <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Payment&view=show#<?= $row["id"] ?>" class="details-button" style="border-radius: 60px; text-decoration: none; font-family: sans-serif; font-size: 14px;">Checkout</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php
            } else {
                echo "Keine Produkte gefunden.";
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        } finally {
            if (isset($saleModel)) {
                $saleModel->closeConnection();
            }
        }
        require 'FooterContentView.php';
        $view = new FooterContentView();
        $view->show();
        require 'jsHeaderView.php';
        $view = new jsHeaderView();
        $view->show();
    }
}
//
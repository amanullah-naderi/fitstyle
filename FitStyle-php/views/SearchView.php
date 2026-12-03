<?php
/*
FitStyle
*/
namespace app\views;
use app\models\SearchModel;

class SearchView
{
    public function show(): void
    {
        require 'HeaderContentView.php';
        $view = new HeaderContentView();
        $view->show();
        $title = "Search";
        require "HeaderView.php";
        $headerView = new HeaderView();
        $headerView->show($title);
        ?>
        <body style="flex-wrap: wrap; align-items: center; height: 100vh;">
        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">SEARCH</h3>

        <?php
        try {
            $model = new SearchModel();
            if (isset($_GET['query'])) {
                $query = $_GET['query'];
                $products = $model->searchProducts($query);

                if (!empty($products)) {
                    foreach ($products as $row) {
                        echo $this->renderProduct($row);
                    }
                } else {
                    echo '<div style="text-align: center; color: white;">No Results Found!</div>';
                }
            } else {
                echo '<div style="text-align: center; color: white;">Type Your Content To Search!</div>';
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        } finally {
            if (isset($model)) {
                $model->closeConnection();
            }
        }
        ?>
        </body>
        <?php
        require 'FooterContentView.php';
        $view = new FooterContentView();
        $view->show();
        require 'jsHeaderView.php';
        $view = new jsHeaderView();
        $view->show();
    }
    private function renderProduct(array $row): string
    {
        return '<div style="background-color: pink; padding: 1px; margin: 33px; margin-left: 141px; border-radius: 55px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); text-align: center; width: 1100px; height: 1220px;">
                <h3 style="font-weight: bold;">' . $row['title'] . '</h3>
                <p>' . $row['description'] . '</p>
                <p style="font-weight: bold;">$' . $row['price'] . '</p>
                <img src="views/img/' . basename($row['url']) . '" alt="' . $row['title'] . '" width="800" height="1000" style="border-radius: 55px;">
                <div class="button-container">
                    <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#' . $row["id"] . '" class="details-button" style="border-radius: 60px; text-decoration: none; font-family: sans-serif; font-size: 20px; padding: 11px;">Details</a>
                    <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Payment&view=show#' . $row["id"] . '" class="details-button" style="border-radius: 60px; text-decoration: none; font-family: sans-serif; font-size: 20px; padding: 11px;">Checkout</a>
                </div>
            </div>';
    }
}
//
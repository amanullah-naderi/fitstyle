<?php
/*
FitStyle
*/
namespace app\views;
class PaymentView
{
    public function show(): void
    {
        require 'HeaderContentView.php';

        $view = new HeaderContentView();
        $view->show();

        $title = "Transaction";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);
        ?>

        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta http-equiv="content-type" content="text/html; charset=utf-8">
            <script src="https://www.paypal.com/sdk/js?client-id=AZjGKd4MK7m5Dvx3Ke1zlQ7D31t-aDFNeowUUEFl63dvRN2NplN3A2jQExxCnUMK87ksUW6HPqeYbZnz&currency=EUR" data-sdk-integration-source="button-factory"></script>
            <style>
                @media screen and (min-width: 300px) {
                    #paypal-button-container {
                        width: 50%;
                    }
                }
                #paypal-button-container {
                    text-align: center;
                    display: flex;
                    padding-top: 39px;
                }
            </style>
        </head>
        <body>
        <div id="paypal-button-container"></div>
        </body>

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
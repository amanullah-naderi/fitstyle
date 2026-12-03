<?php
/*
FitStyle
*/
namespace app\views;
class IndexView
{
    function show(): void
    {
        $title = "Homepage";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);

        require 'HeaderIndexView.php';

        $view = new HeaderIndexView();
        $view->show();

        require 'SlideShowView.php';

        $view = new SlideShowView();
        $view->show();

        require 'ProductUpView.php';

        $view = new ProductUpView();
        $view->show();

        require 'ProductDownView.php';

        $view = new ProductDownView();
        $view->show();

        require 'FooterContentView.php';

        $view = new FooterContentView();
        $view->show();

        require "jsHeaderView.php";

        $view = new jsHeaderView();
        $view->show();

    }
}
//
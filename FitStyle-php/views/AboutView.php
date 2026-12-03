<?php
/*
FitStyle
*/
namespace app\views;
class AboutView
{
    function show(): void
    {
        require 'HeaderContentView.php';

        $view = new HeaderContentView();
        $view->show();

        $title = "About";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);


        echo <<<ABOUT
        <section style="margin: 13px; text-align: center">
            <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">About</h3>
            <p><strong>FitStyle is your Choice</strong></p>
            <p>Plattform der EU-Kommission zur Online-Streitbeilegung.<br>
            <p>Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.</p><br>
            <p>Der Verkäufer ist zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle<br>
            <p>weder verpflichtet noch bereit.</p>
        </section>
        ABOUT;

        require 'FooterContentView.php';

        $view = new FooterContentView();
        $view->show();

        require 'jsHeaderView.php';

        $view = new jsHeaderView();
        $view->show();

    }
}
//
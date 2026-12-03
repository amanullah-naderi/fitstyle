<?php
/*
FitStyle
*/
namespace app\views;
class PrivacyView
{
    function show(): void
    {
        require 'HeaderContentView.php';

        $view = new HeaderContentView();
        $view->show();

        $title = "Privacy";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);

        echo <<<PRIVACY
        <body>
        <section style="margin: 13px; text-align: center">
            <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">Privacy</h3>
            <p><strong>INFORMATION ÜBER DIE ERHEBUNG PERSONENBEZOGENER DATEN UND KONTAKTDATEN DES VERANTWORTLICHEN</strong></p>
            <p>Wir freuen uns, dass Sie unsere Website besuchen und bedanken uns für Ihr Interesse. Im Folgenden informieren wir Sie über den Umgang mit Ihren personenbezogenen Daten bei der Nutzung unserer Website. Personenbezogene Daten sind hierbei alle Daten, mit denen Sie persönlich identifiziert werden können.</p><br>
        </section>
        </body>
        PRIVACY;

        require 'FooterContentView.php';

        $view = new FooterContentView();
        $view->show();

        require 'jsHeaderView.php';

        $view = new jsHeaderView();
        $view->show();

    }
}
//
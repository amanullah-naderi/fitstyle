<?php
/*
FitStyle
*/
namespace app\views;
class FooterContentView
{
    public function show(): void
    {
        echo <<<FOOTERCONTENT
        <h5 style="font-size:34px; font-family:GOOD, ui-serif !important; text-align: center"><strong>FitStyle is your choice!</strong></h5>
        <h2 style="text-align: center">Available Payment</h2>
        
        <div id="content">
            <div id="horizontal-list">
                <ul>
                    <li><img src="views/img/visa.png" alt="visa"></li>
                    <li><img src="views/img/american-express.png" alt="american-express"></li>
                    <li><img src="views/img/apple-pay.png" alt="apple-pay"></li>
                    <li><img src="views/img/master-card.png" alt="master-card"></li>
                    <li><img src="views/img/paypal.png" alt="paypal"></li>
                    <li><img src="views/img/ru_pay.png" alt="ru_pay"></li>
                    <li><img src="views/img/maestro.png" alt="maestro"></li>
                </ul>
            </div>
        </div>
        
        <footer>
            <ul class="homepage-content">
                <li>
                    <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Imprint&view=show">Imprint</a>
                </li>
                <li>
                    <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Privacy&view=show">Privacy</a>
                </li>
            </ul>
        </footer>
        FOOTERCONTENT;
    }
}
//
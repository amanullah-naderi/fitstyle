<?php
/*
FitStyle
*/
namespace app\views;
class SlideShowView
{
    public function show(): void
    {
        echo <<<SLIDESHOW
        <div>
            <h1><span style="color: #ffdd03; font-size: 111px">Nr. One<br></span>in your city</h1>
            <h5 style="text-align:center; font-size: 44px; margin: 0; padding: 0; filter: motionBlur(9px)">OUR NEW STYLES</h5>
            <div class="slideshow-container">
        SLIDESHOW;

                for ($i = 1; $i <= 4; $i++) {
                    echo '<div class="mySlides fade">
                            <div class="number_text">' . $i . ' / 4 <br><strong><br>FitStyle Collection ' . $i . '</strong></div>
                            <img src="views/img/slide' . $i . '.jpg" style="width:100%; border-radius: 33px" alt="slide' . $i . '">
                        </div>';
                }

                echo <<<SLIDESHOW
            </div>
            <div style="text-align:center">
        SLIDESHOW;

                for ($i = 1; $i <= 4; $i++) {
                    echo '<span class="dot"></span>';
                }

                echo <<<SLIDESHOW
            </div>
        </div>
        SLIDESHOW;
    }
}
//
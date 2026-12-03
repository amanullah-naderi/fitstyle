<?php
/*
FitStyle
*/
namespace app\views;
class jsHeaderView
{
    function show(): void
    {
        echo <<<JS
        <script src="views/js/cart.js"></script>
        <script src="views/js/logic.js"></script>
        <script src="views/js/slideshow.js"></script>
        JS;
    }
}
//
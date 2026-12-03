<?php
/*
FitStyle
*/
namespace app\views;
class HeaderIndexView
{
    public function show(): void
    {

        $username = isset($_SESSION["username"]) ? $_SESSION["username"] : null;

        echo <<<HEADERINDEX
        <header>
            <div class="header-style">
                <a class="shopping-cart" style="font-size: 33px" href="http://localhost/FitStyle_Dynamisch/index.php?page=Cart&view=show"><i class="fa fa-shopping-cart"></i><span id="cart-count">0</span></a>
                <a class="header-style-color" href="http://localhost/FitStyle_Dynamisch/index.php?page=Women&view=show">Women</a>
                <a class="header-style-color" href="http://localhost/FitStyle_Dynamisch/index.php?page=Men&view=show">Men</a>
                <a class="header-style-color-sale" href="http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show">
                    <div class="dropdown">
                        <button class="drop_button">Shop</button>
                        <div class="dropdown-content">
                            <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Women&view=show">Women</a>
                            <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Men&view=show">Men</a>
                            <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Sale&view=show" style="color: red">Sale</a>
                        </div>
                    </div>
                </a>
                <span class="menu-navigation" style="font-size:44px; cursor:pointer;" onclick="openNav()">&#9776;</span>
                <main>
                    <form action="http://localhost/FitStyle_Dynamisch/index.php?page=Search&view=show&query=" method="GET" onsubmit="return validateSearchForm();">
                        <label for="search">
                            <input type="search" id="search" name="query" placeholder=" &#xf002; search"
                                   style="color: white; font-family: 'FontAwesome',serif;">
                        </label>
                    </form>
                </main>
HEADERINDEX;

        $this->showUsernameAndRole();

        echo <<<HEADERINDEX
            </div>
        </header>
        
        <div>
            <img class="header-image" src="views/img/header1_homepage.jpg" alt="header-image">
            <a class="header-logo" href="http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show"><img src="views/img/logo.png" alt="logo"></a>
        </div>
        
        <div id="myNav" class="overlay">
            <a href="javascript:void(0)" class="close_button" onclick="closeNav()">&times;</a>
            <div class="overlay-content">
                <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Login&view=show">Log in</a>
                <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Logout&view=show">Logout</a>
                <a href="http://localhost/FitStyle_Dynamisch/index.php?page=SignUp&view=show">Sign up</a>
                <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Contact&view=show">Contact</a>
                <a href="http://localhost/FitStyle_Dynamisch/index.php?page=About&view=show">About</a>
            </div>
        </div>
        <nav>
            <ul class="homepage-content">
                <li><a href="http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show#new-style">NEW-STYLE</a></li>
                <li><a href="http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show">
                        <div class="dropdown-home">
                            <i class="fa fa-home"></i>
                            <div class="dropdown-content-home">
                                <div class="desc"></div>
                            </div>
                        </div>
                    </a></li>
                <li><a href="http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show#bestseller">BESTSELLER</a></li>
            </ul>
        </nav>
HEADERINDEX;
    }
    private function showUsernameAndRole(): void
    {
        echo '<div id="user-info">';

        if (isset($_SESSION["username"])) {
            $username = $_SESSION["username"];

            $isAdmin = isset($_SESSION["admin"]) && $_SESSION["admin"];

            if ($isAdmin) {
                echo "<a id='username-display' href='http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show'>$username</a>";
            } else {
                echo "<a <span id='username-display' href='http://localhost/FitStyle_Dynamisch/index.php?page=User&view=show'>$username</span></a>";
                echo "<span id='admin-symbol'>user</span>";
            }

            if ($isAdmin) {
                echo "<span id='admin-symbol'>admin</span>";
            }
        } else {
            echo "<span id='username-display'>👤</span>";
            echo "<span id='username-display'>Guest</span>";
        }

        echo '</div>';
    }

}
//
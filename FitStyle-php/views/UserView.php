<?php
/*
FitStyle
*/
namespace app\views;

class UserView
{
    public function show($userData): void
    {
        require 'HeaderContentView.php';
        $view = new HeaderContentView();
        $view->show();
        $title = "User";
        require "HeaderView.php";
        $headerView = new HeaderView();
        $headerView->show($title);
        echo '<div id="UserData">';
        echo '<h3 class="a" style="text-align: center;">Your Data</h3>';
        echo '<table border="1">';
        echo '<tr><th>Username</th><th>Street</th><th>House Number</th><th>Postcode</th><th>City</th><th>Email</th></tr>';
        if ($userData) {
            echo '<tr>';
            echo '<td>' . $userData['username'] . '</td>';
            echo '<td>' . $userData['street'] . '</td>';
            echo '<td>' . $userData['hnr'] . '</td>';
            echo '<td>' . $userData['postcode'] . '</td>';
            echo '<td>' . $userData['city'] . '</td>';
            echo '<td>' . $userData['email'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';
        echo '<style>';
        echo '.form-group { margin-bottom: 15px; }';
        echo '.add { width: 100%; padding: 8px; box-sizing: border-box; }';
        echo '.ChangeDatenForm { max-width: 500px; margin: 0 auto; }';
        echo '#UserData, #ChangeDaten { margin-bottom: 30px; }';
        echo 'table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }';
        echo 'th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
        echo 'th { background-color: #f2f2f2; }';
        echo '</style>';
        echo <<<CHANGEDATEN
        <div id="ChangeDaten">
            <h3 class="a" style="text-align: center;">Change Data</h3>
            <form class="ChangeDatenForm" action="http://localhost/FitStyle_Dynamisch/index.php?page=User&view=changeData" method="post">
                <div class="form-group">
                    <label class="ad" for="change_data_username">Username:</label>
                    <input class="add" type="text" id="change_data_username" name="change_data_username">
                </div>
                <div class="form-group">
                    <label class="ad" for="new_street">New Street:</label>
                    <input class="add" type="text" id="new_street" name="new_street">
                </div>
                <div class="form-group">
                    <label class="ad" for="new_hnr">New House Number:</label>
                    <input class="add" type="text" id="new_hnr" name="new_hnr">
                </div>
                <div class="form-group">
                    <label class="ad" for="new_postcode">New Postcode:</label>
                    <input class="add" type="text" id="new_postcode" name="new_postcode">
                </div>
                <div class="form-group">
                    <label class="ad" for="new_city">New City:</label>
                    <input class="add" type="text" id="new_city" name="new_city">
                </div>
                <div class="form-group">
                    <label class="ad" for="new_email">New Email:</label>
                    <input class="add" type="text" id="new_email" name="new_email">
                </div>
                <div class="form-group" style="text-align: center;">
                    <input class="add" type="submit" value="Change Data">
                </div>
            </form>
        </div>
CHANGEDATEN;
        require 'FooterContentView.php';
        $view = new FooterContentView();
        $view->show();
        require 'jsHeaderView.php';
        $view = new jsHeaderView();
        $view->show();
    }
}
//
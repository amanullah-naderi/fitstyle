<?php
/*
FitStyle
*/
namespace app\views;
use app\models\ContactModel;

class ContactView
{
    public function show(): void
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST["name"];
            $email = $_POST["email"];
            $message = $_POST["message"];
            try {
                $conn = new \mysqli("localhost", "FitStyle", "123456", "FitStyle");
                $contactModel = new ContactModel($conn);
                $result = $contactModel->saveContactData($name, $email, $message);
                echo "<script>
                        alert('$result');
                        window.location.href = 'http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show';
                    </script>";
            } catch (\Exception $e) {
                echo "<script>
                        alert('Error: " . $e->getMessage() . "');
                        window.location.href = 'http://localhost/FitStyle_Dynamisch/index.php?page=Contact&view=show';
                    </script>";
            }
        }
        require 'HeaderContentView.php';
        $view = new HeaderContentView();
        $view->show();
        $title = "Contact";
        require "HeaderView.php";
        $headerView = new HeaderView();
        $headerView->show($title);
        echo <<<CONTACT
        <body>
        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">CONTACT</h3>
        <div id="contact">
            <form class="contact" action="http://localhost/FitStyle_Dynamisch/index.php?page=Contact&view=show" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required><br><br>
                <label for="email">E-Mail:</label>
                <input type="email" id="email" name="email" required><br><br>
                <label for="message">Message:</label><br>
                <textarea id="message" name="message" rows="4" cols="50" required></textarea><br><br>
                <input type="submit" value="Send">
            </form>
        </div>
        </body>
CONTACT;
        require 'FooterContentView.php';
        $view = new FooterContentView();
        $view->show();
        require 'jsHeaderView.php';
        $view = new jsHeaderView();
        $view->show();
    }
}
//
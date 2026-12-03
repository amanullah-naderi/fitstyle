<?php
/*
FitStyle
*/
namespace app\views;
use app\models\LoginModel;

class LoginView
{
    public function show(): void
    {
        if (isset($_SESSION["username"])) {
            // User is already logged in
            $this->redirectToIndex();
        }
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST["username"];
            $password = $_POST["password"];

            try {
                $model = new LoginModel();

                if ($model->loginUser($username, $password)) {
                    // User logged in successfully
                    $this->redirectToIndex();
                } else {
                    // Login failed
                    $this->showLoginFailedMessage();
                }
            } catch (\Exception $e) {
                echo "Error: " . $e->getMessage();
            } finally {
                if (isset($model)) {
                    $model->closeConnection();
                }
            }
        }
        require 'HeaderContentView.php';
        $view = new HeaderContentView();
        $view->show();
        $title = "Login";
        require "HeaderView.php";
        $headerView = new HeaderView();
        $headerView->show($title);
        $this->renderLoginForm();
        require 'FooterContentView.php';
        $view = new FooterContentView();
        $view->show();
        require 'jsHeaderView.php';
        $view = new jsHeaderView();
        $view->show();
    }
    private function redirectToIndex(): void
    {
        echo "<script>
                alert('You are already logged in as {$_SESSION["username"]}.');
                window.location.href = 'http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show';
            </script>";
        exit();
    }
    private function showLoginFailedMessage(): void
    {
        echo "<script>
                alert('Login failed. Please try again.');
                window.location.href = 'http://localhost/FitStyle_Dynamisch/index.php?page=Login&view=show';
            </script>";
    }
    private function renderLoginForm(): void
    {
        ?>
        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">LOG-IN</h3>
        <div id="login">
            <form class="login" action="http://localhost/FitStyle_Dynamisch/index.php?page=Login&view=show" method="post">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username"><br><br>
                <label for="password">Password:</label>
                <label>
                    <input type="checkbox" onclick="toggleLoginPasswordVisibility()">
                </label>
                <input type="password" id="password" name="password"><br><br>
                <input type="submit" value="Login">
            </form>
        </div>
        <?php
    }
}
//
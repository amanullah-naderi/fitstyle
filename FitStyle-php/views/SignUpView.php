<?php
/*
FitStyle
*/
namespace app\views;

class SignUpView
{
    public function show($message = null): void
    {
        require 'HeaderContentView.php';

        $view = new HeaderContentView();
        $view->show();

        $title = "SignUp";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);

        echo <<<SIGNUP
        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">SIGN-UP</h3>
        <div id="sign-up">
            <form class="sign-up" action="http://localhost/FitStyle_Dynamisch/index.php?page=SignUp&view=show" method="post">
                <label for="new_username">New Username:</label>
                <input type="text" id="new_username" name="new_username" required><br><br>

                <label for="new_password">New Password:</label>
                <label>
                    <input type="checkbox" onclick="toggleSignUpPasswordVisibility()">
                </label>
                <input type="password" id="new_password" name="new_password" required><br><br>

                <label for="confirm_password">Confirm Password:</label>
                <label>
                    <input type="checkbox" onclick="toggleConfirmPasswordVisibility()">
                </label>
                <input type="password" id="confirm_password" name="confirm_password" required><br><br>

                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstname" required><br><br>

                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" required><br><br>

                <label for="street">Street:</label>
                <input type="text" id="street" name="street" required><br><br>

                <label for="hnr">House Number:</label>
                <input type="text" id="hnr" name="hnr" required><br><br>

                <label for="postcode">Postcode:</label>
                <input type="text" id="postcode" name="postcode" required><br><br>

                <label for="city">City:</label>
                <input type="text" id="city" name="city" required><br><br>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required><br><br>

                <label for="role">Role:</label>
                <input type="text" style="text-align: center; width: 33%" id="role" name="role" value="User" readonly><br>

                <input type="submit" value="Sign Up">
            </form>
            <p>$message</p>
        </div>
        SIGNUP;
        require 'FooterContentView.php';

        $view = new FooterContentView();
        $view->show();

        require 'jsHeaderView.php';

        $view = new jsHeaderView();
        $view->show();

    }
}
//
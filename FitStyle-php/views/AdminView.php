<?php
/*
FitStyle
*/
namespace app\views;
class AdminView
{
    public function show(array $users, array $feedback): void
    {
        require 'HeaderContentView.php';

        $headerView = new HeaderContentView();
        $headerView->show();

        $title = "Administrator";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);

        echo <<<HTML
        <body style="flex-wrap: wrap; align-items: center; height: 100vh;">
        <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">ADMINISTRATOR</h3>
        HTML;

        $this->showAddUserForm();
        $this->showExistingUsers($users);
        $this->showFeedback($feedback);

        require 'FooterContentView.php';

        $footerView = new FooterContentView();
        $footerView->show();

        require 'jsHeaderView.php';

        $jsView = new jsHeaderView();
        $jsView->show();
    }
    public function showAddUserForm(): void
    {
        echo <<<ADDUSER
            <div id="AddUser">
            <h3 class="a">Add User</h3>
            <form class="AddUserForm" action="http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show" method="post">
                <div class="form-group">
                    <label class="ad" for="new_username">New Username:</label>
                    <input class="add" type="text" id="new_username" name="new_username">
                </div>
                <div class="form-group">
                    <label class="ad" for="new_password">New Password:</label>
                <label>
                    <input type="checkbox" onclick="toggleSignUpPasswordVisibility()">
                </label>
                    <input class="add" type="password" id="new_password" name="new_password">
                </div>
                <div class="form-group">
                    <label class="ad" for="confirm_password">Confirm Password:</label>
                 <label>
                    <input type="checkbox" onclick="toggleConfirmPasswordVisibility()">
                </label>
                    <input class="add" type="password" id="confirm_password" name="confirm_password">
                </div>
                <div class="form-group">
                    <label class="ad" for="firstname">First Name:</label>
                    <input class="add" type="text" id="firstname" name="firstname">
                </div>
                <div class="form-group">
                    <label class="ad" for="lastname">Last Name:</label>
                    <input class="add" type="text" id="lastname" name="lastname">
                </div>
                <div class="form-group">
                    <label class="ad" for="street">Street:</label>
                    <input class="add" type="text" id="street" name="street">
                </div>
                <div class="form-group">
                    <label class="ad" for="hnr">House Number:</label>
                    <input class="add" type="text" id="hnr" name="hnr">
                </div>
                <div class="form-group">
                    <label class="ad" for="postcode">Postcode:</label>
                    <input class="add" type="text" id="postcode" name="postcode">
                </div>
                <div class="form-group">
                    <label class="ad" for="city">City:</label>
                    <input class="add" type="text" id="city" name="city">
                </div>
                <div class="form-group">
                    <label class="ad" for="email">Email Address:</label>
                    <input class="add" type="email" id="email" name="email">
                </div>
                <div class="form-group">
                    <label class="ad" for="role">Role:</label>
                    <input class="add" type="radio" id="user_role" name="role" value="User" checked>
                    <label class="radio-label" for="user_role">User</label>
                    <input class="add" type="radio" id="admin_role" name="role" value="Admin">
                    <label class="radio-label" for="admin_role">Admin</label>
                </div>
                <div class="form-group">
                    <input class="add" type="submit" value="Add User">
                </div>
            </form>
        </div>
        ADDUSER;
    }

    public function showExistingUsers(array $users): void
    {
        echo '<div id="existingUsers">';
        echo '<h3>USERS</h3>';
        echo '<table>';
        echo '<thead>';
        echo '<tr>';
        echo '<th style="text-align: center">Username</th>';
        echo '<th style="text-align: center">Name</th>';
        echo '<th style="text-align: center">Email</th>';
        echo '<th style="text-align: center">Role</th>';
        echo '<th style="text-align: center">Delete</th>';
        echo '<th style="text-align: center">Action</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        foreach ($users as $user) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($user['username']) . '</td>';
            echo '<td>' . htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) . '</td>';
            echo '<td>' . htmlspecialchars($user['email']) . '</td>';
            echo '<td>' . htmlspecialchars($user['role']) . '</td>';
            echo '<td>';
            echo '<form action="http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show" method="post">';
            echo '<input type="hidden" name="delete_username" value="' . htmlspecialchars($user['username']) . '">';
            echo '<input type="submit" value="Delete User">';
            echo '</form>';
            echo '</td>';
            echo '<td>';
            echo '<form action="http://localhost/FitStyle_Dynamisch/index.php?page=Admin&view=show" method="post">';
            echo '<input type="hidden" name="change_role_username" value="' . htmlspecialchars($user['username']) . '">';
            echo '<select name="new_role">';
            echo '<option value="User" ' . (htmlspecialchars($user['role']) == 'User' ? 'selected' : '') . '>User</option>';
            echo '<option value="Admin" ' . (htmlspecialchars($user['role']) == 'Admin' ? 'selected' : '') . '>Admin</option>';
            echo '</select>';
            echo '<input type="submit" value="Change Role">';
            echo '</form>';
            echo '</td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
    public function showFeedback(array $feedback): void
    {
        echo '<div id="existingContacts">';
        echo '<h3 style="text-align: center">FEEDBACK</h3>';
        echo '<table>';
        echo '<thead>';
        echo '<tr>';
        echo '<th style="text-align: center">Name</th>';
        echo '<th style="text-align: center">Email</th>';
        echo '<th style="text-align: center">Message</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        foreach ($feedback as $contact) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($contact['name']) . '</td>';
            echo '<td>' . htmlspecialchars($contact['email']) . '</td>';
            echo '<td>' . htmlspecialchars($contact['message']) . '</td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
}
//
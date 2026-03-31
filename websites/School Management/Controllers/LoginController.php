<?php

namespace AS1\Controllers;

// This class is used to handle login logic
class LoginController {
    public function __construct(
        private \AS1\classes\DatabaseTable $userTable
    ) {}

    // function to show login page
    public function showLogin() {
        $error = '';

        if (isset($_POST['submit'])) {

            $users = $this->userTable->find('username', $_POST['username']);
            $user = $users[0] ?? false;

            if ($user != false && password_verify($_POST['password'], $user->password)) {
                
                $_SESSION['loggedin'] = true;
                $_SESSION['userId'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['userRole'] = $user->userRole;

                if ($user->userRole === 'superadmin') {
                    header('Location: /users/edit');
                }
                else {
                    header('Location: /subjects/home');
                }
                exit;
            }
            else {
                $error = 'Sorry, your account could not be found';
            }

        }

        return [
                'template' => 'login.html.php',
                'variables' => ['error' => $error],
            ];

        
        
    }

    // function to logout
    public function logout() {
        unset($_SESSION['loggedin']);
        unset($_SESSION['userRole']);

        header('Location: /login/showLogin');
        exit;
    }
}
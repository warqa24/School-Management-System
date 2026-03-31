<?php

namespace AS1\Controllers;

// This class is for superadmins only, who can add, edit, or delete users
class UserController {

    public function __construct(

        private \AS1\classes\DatabaseTable $userTable,
        private \AS1\classes\BaseController $userEntity

    ) {}

    public function list() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'superadmin') {
            return $this->userEntity->list();
        }
        else {
            echo 'Only superadmins can access this page';
            exit;
        }
        
    }

    // This function is used to add or edit an user
    public function edit() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'superadmin') {

            $editRecord = false;

            if (isset($_POST['user'])) {
                $record = $_POST['user'];

                // if password is added/changed hash it
                if (!empty($record['password'])) {
                    $record['password'] = password_hash($record['password'], PASSWORD_DEFAULT);
                }
                else {
                    // if password is not changed keep the old password and change other details
                    unset($record['password']);
                }

                if ($record['userRole'] == 'superadmin') {
                    echo 'Cannot add superadmin';
                    exit;
                }

                $this->userTable->save($record);

                header('Location: /users/list');
                exit;
            }

            if (isset($_GET['id'])) {
                $result = $this->userTable->find('id', $_GET['id']);
                $editRecord = $result[0];
            }

            $records = $this->userTable->findAll();

            return [
                'template' => 'listUsers.html.php',
                'variables' => [
                    'records' => $records,
                    'editRecord' => $editRecord
                ],
                'title' => 'Manage Users'
            ];
        }
        else {
            echo 'Only superadmins cann access this account';
            exit;
        }
    }

    // This function is used to delete a user
    public function delete() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'superadmin') {
            return $this->userEntity->delete();
        }
        else {
            echo 'Only superadmins cann access this account';
            exit;
        }
    }

        
}

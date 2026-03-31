<?php

namespace AS1\Controllers;

// This class is simlar to CourseController and follows almost the exact structure, of adding, editing, and deleting a module
class ModuleController {

    public function __construct(

        private \AS1\classes\DatabaseTable $moduleTable,
        private \AS1\classes\DatabaseTable $courseTable,
        private \AS1\classes\BaseController $moduleEntity

    ) {}

    public function list() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            $page = $this->moduleEntity->list();

            $page['variables']['courses'] = $this->courseTable->findAll();

            return $page;
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }

    public function edit() {

        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            $page = $this->moduleEntity->edit();
            $page['variables']['courses'] = $this->courseTable->findAll();

            if (isset($_POST['module'])) {
                $record = $_POST['module'];

                $this->moduleTable->save($record);

                header('Location: /modules/list');
                exit;
            }
            
            
            return $page;

        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }

    public function delete() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            return $this->moduleEntity->delete();
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }
        
}

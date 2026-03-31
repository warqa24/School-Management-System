<?php

namespace AS1\Controllers;

// This class is simlar to CourseController and follows almost the exact structure of listing,
// adding, editing, and deleting a subject

class SubjectController {

    public function __construct(

        private \AS1\classes\DatabaseTable $subjectTable,
        private \AS1\classes\DatabaseTable $courseTable,
        private \AS1\classes\DatabaseTable $moduleTable,
        private \AS1\classes\BaseController $subjectEntity

    ) {}

    public function list() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            return $this->subjectEntity->list();
        }

    }

    public function edit() {

        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            return $this->subjectEntity->edit();
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }

    public function delete() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            return $this->subjectEntity->delete();
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }

    // This function is responsible to show 10 subjects per page 
    // Reference is added in DatabaseTable.php
    public function view() {

        $findSubject = $this->subjectTable->find('subjectId', $_GET['subjectId']);
        $subject = $findSubject[0] ?? null;

        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        }
        else {
            $page = 1;
        }

        $limit = 10;

        $offset = ($page - 1) * $limit;

        $courses = $this->courseTable->showPages('subjectId', $_GET['subjectId'], $limit, $offset);

        $subjects = $this->subjectTable->findAll();


        return [
            'template' => 'subject-area.html.php',
            'variables' => [
                'subject' => $subject,
                'courses' => $courses,
                'subjects' => $subjects,
                'moduleTable' => $this->moduleTable,
                'page' => $page
            ],
            'title' => $subject->subjectName
        ];
    }

    // This is the home page for the website
    public function home() {

        $subjects = $this->subjectTable->findAll();

        return [
            'template' => 'index.html.php',
            'variables' => [
                'subjects' => $subjects
            ],
            'title' => 'Home'
            ];
    }

    

}

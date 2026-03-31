<?php

namespace AS1\Controllers;

// This class is used to add,edit, and delete courses from the website and use
// BaseController for the functionalities
class CourseController {

    public function __construct(

        private \AS1\classes\DatabaseTable $courseTable,
        private \AS1\classes\DatabaseTable $subjectTable,
        private \AS1\classes\BaseController $courseEntity

    ) {}

    public function list() {
        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] == 'admin') {
            $page = $this->courseEntity->list();

            $page['variables']['subjects'] = $this->subjectTable->findAll();

            return $page;
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
        
    }

    public function edit() {

        if (isset($_SESSION['userRole']) && $_SESSION['userRole'] === 'admin') {
            $page = $this->courseEntity->edit();

            $page['variables']['subjects'] = $this->subjectTable->findAll();

            if (isset($_POST['course'])) {
                $record = $_POST['course'];

                $record['partTime'] = $record['partTime'] ?? 'No';

                $this->courseTable->save($record);

                header('Location: /courses/list');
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
            return $this->courseEntity->delete();
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }

    // This function is used to search courses based on the matched criteria and uses pagination
    // The reference is added in the DatabaseTable.php
    public function searchCourse() {

        $subjects = $this->subjectTable->findAll();    
        

        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        }
        else {
            $page = 1;
        }

        $limit = 10;

        $offset = ($page - 1) * $limit;

        $subjectId = $_GET['subjectId'] ?? '';
        $type = $_GET['type'] ?? '';
        $min_year = $_GET['min_year'] ?? '';
        $max_year = $_GET['max_year'] ?? '';
        $partTime = $_GET['partTime'] ?? '';

        $courses = $this->courseTable->search($limit, $offset);
        
        return [
            'template' => 'search.html.php',
            'variables' => [
                'subjects' => $subjects,
                'courses' => $courses,
                'subjectId' => $subjectId,
                'type' => $type,
                'min_year' => $min_year,
                'max_year' => $max_year,
                'partTime' => $partTime,
                'page' => $page
            ],
            'title' => 'Search'
        ];
    }


        
}

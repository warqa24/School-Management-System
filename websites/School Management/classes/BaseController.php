<?php

namespace AS1\classes;

// This Class is used as a generic class which have the common functions of adding, editing and deleting
// and these functions are used by SubjectController, CourseController, and ModuleController since they all had
// similar functionality
class BaseController {

    public function __construct(
        private DatabaseTable $table,
        private string $id,
        private string $route,
        private string $templateFile,
        private string $entityName
    ) {}
    

    public function list() {
        $records = $this->table->findAll();

        return [
            'template' => $this->templateFile,
            'variables' => [
                'records' => $records

            ]
        ];

    }

    public function edit() {

        if (isset($_POST[$this->entityName])) {
            $record = $_POST[$this->entityName];
            $this->table->save($record);

            header('Location: /'. $this->route . '/list');
            exit;
        }
        else {
            if (isset($_GET[$this->id])) {
                $result = $this->table->find($this->id, $_GET[$this->id]);
                $editRecord = $result[0];
            }
            else {
                $editRecord = false;
            }

            $records = $this->table->findAll();

            return [
                'template' => $this->templateFile,
                'variables' => [
                    'records' => $records,
                    'editRecord' => $editRecord
                ],
                'title' => 'Manage ' . $this->route
            ];
        }

        
    }

    public function delete() {
        if (isset($_POST[$this->id])) {
            $this->table->delete($this->id, $_POST[$this->id]);
        }

         header('Location: /'. $this->route . '/list');
        exit;
    }
}
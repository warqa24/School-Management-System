<?php
session_start();

require '../loadTemplate.php';

$pdo = new \PDO('mysql:host=mysql;dbname=assignment;charset=utf8', 'student', 'student');

// autoload function
function autoload($className) {
    $className = str_replace('AS1\\', '', $className);
    require '../' . str_replace('\\', '/', $className) . '.php';
}

spl_autoload_register('autoload');



// Database Tables
$userTable = new \AS1\classes\DatabaseTable($pdo, 'users', 'id', 'stdClass', []);
$subjectTable = new \AS1\classes\DatabaseTable($pdo, 'subjects', 'subjectId', 'stdClass', []);
$courseTable = new \AS1\classes\DatabaseTable ($pdo, 'courses', 'courseId', \AS1\classes\Course::class, []);
$moduleTable = new \AS1\classes\DatabaseTable ($pdo, 'modules', 'moduleId', \AS1\classes\Module::class, []);
$enquiryTable = new \AS1\classes\DatabaseTable($pdo, 'enquiries', 'enquiryId', 'stdClass', []);

// Entities for base controller
$userEntity = new \AS1\classes\BaseController($userTable, 'id', 'users', 'listUsers.html.php', 'user');
$subjectEntity = new \AS1\classes\BaseController($subjectTable, 'subjectId', 'subjects', 'listSubjects.html.php', 'subject');
$courseEntity = new \AS1\classes\BaseController($courseTable, 'courseId', 'courses', 'listCourses.html.php', 'course');
$moduleEntity = new \AS1\classes\BaseController($moduleTable, 'moduleId', 'modules', 'listModules.html.php', 'module');
$enquiryEntity = new \AS1\classes\BaseController($enquiryTable, 'enquiryId', 'enquiries', 'enquiry.html.php', 'enquiry');

// Controllers
$controllers= [];

$controllers['login'] = new \AS1\Controllers\LoginController($userTable);
$controllers['users'] = new \AS1\Controllers\UserController($userTable, $userEntity);
$controllers['subjects'] = new \AS1\Controllers\SubjectController($subjectTable, $courseTable, $moduleTable, $subjectEntity);
$controllers['courses'] = new \AS1\Controllers\CourseController($courseTable, $subjectTable, $courseEntity);
$controllers['modules'] = new \AS1\Controllers\ModuleController($moduleTable, $courseTable, $moduleEntity);
$controllers['enquiries'] = new \AS1\Controllers\EnquiryController($enquiryTable, $courseTable, $subjectTable, $userTable, $enquiryEntity);

$pageName = ltrim(explode('?', $_SERVER['REQUEST_URI'])[0], '/');

// This is single entry point of the website
if ($pageName != '') {
    list($controllerName, $functionName) = explode('/', $pageName);
    $page = $controllers[$controllerName]->$functionName();
}
else {
    $page = $controllers['subjects']->home();
}

echo loadTemplate('../templates/' . $page['template'], $page['variables']);


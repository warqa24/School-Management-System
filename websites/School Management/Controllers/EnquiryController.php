<?php
namespace AS1\Controllers;

// This class is responsible to submit and handle enquiries, depending on who is logged in
class EnquiryController {

    public function __construct(
        private \AS1\classes\DatabaseTable $enquiryTable,
        private \AS1\classes\DatabaseTable $courseTable,
        private \AS1\classes\DatabaseTable $subjectTable,
        private \AS1\classes\DatabaseTable $userTable,
        private \AS1\classes\BaseController $enquiryEntity
    ) {}

    
    public function view() {
        $courses = $this->courseTable->findAll();
        $subjects = $this->subjectTable->findAll();

        return [
            'template' => 'enquiry.html.php',
            'variables' => [
                'courses' => $courses,
                'subjects' => $subjects
            ]
        ];

    }

    // Everyone can submit an enquiry
    // Reference: https://www.youtube.com/watch?v=bHIZxM00nEE
    // Took a little help and understood the idea from this video on how to separate
    // pending and responded enquiries, rest was easily done
    public function submitEnquiry() {
        $message = null;

        if (isset($_POST['submit']) && isset($_POST['enquiry'])) {
            $record = $_POST['enquiry'];
            if (empty($record['name']) || empty($record['email']) || empty($record['courseId']) || empty($record['text'])) {
                $message = 'Please fill in all details before submitting';
            }
            else {
                $record['status'] = 'Pending';
                $record['userId'] = null;

                $this->enquiryTable->save($record);

                $message = 'Enquiry submitted successfully';
            }
            
            

        }

        $courses = $this->courseTable->findAll();
        $subjects = $this->subjectTable->findAll();

        return [
            'template' => 'enquiry.html.php',
            'variables' => [
                'courses' => $courses,
                'subjects' => $subjects,
                'message' => $message
            ]
        ];
    }

    public function list() {

    $userRole = $_SESSION['userRole'] ?? null;

    if (isset($userRole) && $userRole === 'admin') {

    // This is used to mark status as pending and show all the pending enquiries accordingly
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
        }
        else {
            $status = 'Pending';
        }

        $enquiries = $this->enquiryTable->find('status', $status);
        $courses = $this->courseTable->findAll();
        $users = $this->userTable->findAll();

        $courseNames = [];
        foreach ($courses as $course) {
            $courseNames[$course->courseId] = $course->title;
        }
        
        $userNames = [];
        foreach ($users as $user) {
            $userNames[$user->id] = $user->username;
        }

        return [
            'template' => 'listEnquiries.html.php',
            'variables' => [
                'enquiries' => $enquiries,
                'courseNames' => $courseNames,
                'userNames' => $userNames,
                'status' => $status
                ]
            ];
        }
        else {
            echo 'Only admins can access this page';
            exit;
        }
    }

    // This functions lists all the enquiries which are responded to and the name of the admin who responded
    public function respondedEnquiries() {
        $userRole = $_SESSION['userRole'] ?? null;
        if (isset($_POST['submit']) && $userRole == 'admin') {

            $record = [
                'enquiryId' => $_POST['enquiryId'],
                'status' => 'Responded',
                'userId' => $_SESSION['userId']
            ];

            $this->enquiryTable->save($record);
        }

        header('Location: /enquiries/list');
        exit;
    }
}
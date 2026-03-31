<!-- This is the html layout for displaying all subjects page !-->

<?php
require 'head.html.php';
?>

    <?php 
    $userRole = $_SESSION['userRole'] ?? null;
    if ($userRole === 'admin') {?>
        <ul>
            <li><a href="/courses/list">Manage Courses</a></li>
            <li><a href="/modules/list">Manage Modules</a></li>
            <li><a href="/login/logout">Logout</a></li>
        </ul>
        <?php } ?>
    
    <ul>
        <li><a href="/courses/searchCourse">Search</a></li>
    </ul>
        
    <h1><?= $subject->subjectName ?> </h1>

    <ul>
        <?php foreach ($courses as $course) { ?>
            <li>
                <h2><?= $course->title ?></h2>

                <p><strong>Type:</strong> <?= $course->type ?></p>
                <p><strong>Duration:</strong> <?= $course->length ?> years</p>
                <p><strong>Can be completed Part Time:</strong> <?= $course->partTime ?></p>

                <p><?= $course->description ?></p>
            
                <h3>Modules</h3>
                <ul>
                    <?php
                    $modules = $moduleTable->find('courseId', $course->courseId);

                    foreach ($modules as $module) { ?>
                        <li>
                            <h4><?= $module->moduleCode ?> - <?= $module->title ?></h4>
                            <p><?= $module->description ?></p>
                        </li>
                    <?php } ?>
                </ul>
            </li>
        <?php } ?>
    </ul>

    <div>
        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <a href="?subjectId=<?= $subject->subjectId ?>&page=<?= $i ?>"><?= $i ?></a>
        <?php } ?>
    </div>

    <?php
    require "foot.html.php";
    ?>

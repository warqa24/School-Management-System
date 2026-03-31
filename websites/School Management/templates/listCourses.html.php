<!-- This is the html layout for managing courses page !-->

<h1>Manage Courses</h1>

<h2>Add Course</h2>

<form action="/courses/edit" method="post">
    <input type="hidden" name="course[courseId]" value = "<?= $editRecord->courseId ?? '' ?>">

    <label>Course Title</label>
    <input type="text" name="course[title]" value="<?= $editRecord->title ?? '' ?> ">

    <label>Length (years)</label>
    <input type="text" name="course[length]" value="<?= $editRecord->length ?? '' ?>" >

    <label>Type</label>
    <input type="text" name="course[type]" value="<?= $editRecord->type ?? '' ?>" >

    <label>Description</label>
    <textarea name="course[description]"><?= $editRecord->description ?? '' ?> </textarea>

    <label>Subject Area</label>
    <select name="course[subjectId]">
        <?php foreach ($subjects as $subject) { ?>
            <?php
            if (isset($editRecord->subjectId) && $editRecord->subjectId == $subject->subjectId) {
                $selected = 'selected';
            }
            else {
                $selected = '';
            }
            ?>
            <option value="<?= $subject->subjectId ?>" <?= $selected ?>>
                    <?=$subject->subjectName ?>     
            </option>
            <?php } ?>
    </select>

    <label>Can be completed Part Time</label>
    <select name="course[partTime]">
        <?php 
        if (isset($editRecord->partTime) && $editRecord->partTime == 'Yes') {
            $selectedYes = 'selected';
            $selectedNo = '';
        }
        else {
            $selectedYes = '';
            $selectedNo = 'selected';
        }
        ?>

        <option value="Yes" <?= $selectedYes ?>>Yes</option>
        <option value="No" <?= $selectedNo ?>>No</option>
    </select>

    <input type="submit" name="submit" value="Add Course">
    
</form>

<h2>Existing Courses</h2>

<?php foreach($records as $course) { ?>

    <div>
        <p><strong>Title: </strong><?= $course->title ?> </p>

        <p><strong>Type: </strong><?= $course->type ?></p>

        <p><strong>Length: </strong><?= $course->length?> years</p>

        <p><strong>Subject Area:</strong>
            <?php foreach($subjects as $subject) {
                if ($subject->subjectId == $course->subjectId) {
                    echo $subject->subjectName;
                    break;
                }
            }
            ?>
        </p>

        <p><strong>Description:</strong> <?= $course->description ?></p>
        
        <p><strong>Can be completed Part Time:</strong> <?= $course->partTime ?? 'No' ?></p>

        <a href="/courses/edit?courseId=<?= $course->courseId ?>">Edit</a>

        <form action="/courses/delete" method="post">
            <input type="hidden" name="courseId" value="<?=$course->courseId ?>">
            <input type="submit" value="Delete">
        </form>
    </div>


    <?php } ?>

<a href="/subjects/home">Go Back</a>

<style>
    label {width: 200px; clear: left; margin-bottom: 10px; margin-top: 10px; display: block;}
    input, select {float: left; margin-bottom: 10px;}

    input[type="submit"] {
        clear: left;
        margin-top: 10px;
    }

    form {
        overflow: hidden;
    }

</style>
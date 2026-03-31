<!-- This is the html layout for adding modules page !-->

<h1>Manage Modules</h1>

<h2>Add Module</h2>

<form action="/modules/edit" method="post">
    
    <input type="hidden" name="module[moduleId]" value = "<?= $editRecord->moduleId ?? '' ?>">

    <label>Module Code</label>
    <input type="text" name="module[moduleCode]" value="<?= $editRecord->moduleCode ?? '' ?>">

    <label>Title</label>
    <input type="text" name="module[title]" value="<?= $editRecord->title ?? '' ?>" >

    <label>Description</label>
    <textarea name="module[description]"><?= $editRecord->description ?? '' ?></textarea>

    <label>Course</label>
    <select name="module[courseId]">
        <?php foreach ($courses as $course) { ?>
            <?php 
            $selected = '';
            if (isset($editRecord->courseId) && $editRecord->courseId == $course->courseId) {
                $selected = 'selected';
            }
            ?>
            <option value="<?= $course->courseId ?>" <?= $selected ?>>
                <?= $course->title ?>
            </option>
            <?php } ?>
    </select>

    <input type="submit" value="Add Module">
    
</form>

<h2>Existing Modules</h2>

<?php foreach($records as $module) { ?>

    <div>
        <p><strong><?= $module->moduleCode ?></strong> - <?= $module->title ?></p>

        <p><strong>Description:</strong> <?= $module->description ?></p>


        <p><strong>Course:</strong>
        
            <?php foreach($courses as $course) {
                if ($course->courseId == $module->courseId) {
                    echo $course->title;
                    break;
                }
            }
            ?>
        </p>

        <a href="/modules/edit?moduleId=<?= $module->moduleId ?>">Edit</a>

        <form action="/modules/delete" method="post">
            <input type="hidden" name="module[moduleId]" value="<?=$module->moduleId ?>">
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
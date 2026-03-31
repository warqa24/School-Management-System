<!-- This is the html layout for managing subjects page !-->

<h1>Manage Subject Areas</h1>

<h2>Add Subject</h2>

<form action="/subjects/edit" method="POST">
    <input type="hidden" name="subject[subjectId]" value="<?= $editRecord->subjectId ?? '' ?>">

    <label>Subject Name</label>
    <input type="text" name="subject[subjectName]" value="<?= $editRecord->subjectName ?? '' ?>">

    <input type="submit" value="Add Subject">
</form>

<h2>Existing Subjects</h2>

<?php foreach($records as $subject) { ?>

    <p>
        <?= $subject->subjectName ?>

        <a href="/subjects/edit?subjectId=<?= $subject->subjectId ?>">Edit</a>

        <form action="/subjects/delete" method="post">
            <input type="hidden" name="subjectId" value="<?=$subject->subjectId ?>">
            <input type="submit" value="Delete">
        </form>
    </p>


    <?php } ?>

<a href="/subjects/home">Go back</a>
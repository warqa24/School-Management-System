<?php
require "head.html.php";
?>
<!-- This is the html layout for enquiries page !-->
 
    <?php 
    $userRole = $_SESSION['userRole'] ?? null;
    if ($userRole === 'admin') { ?>
        <a href="/enquiries/list">View All Enquiries</a>
    <?php } ?>
    
    <h1>Make an enquiry</h1>

    <?php if (!empty($message)) { ?>
        <em><?= $message ?></em>
    <?php }  ?>

    <form action="/enquiries/submitEnquiry" method="post">
        <label>Your name</label>
        <input type="text" name="enquiry[name]" />

        <label>Email address</label>
        <input type="text" name="enquiry[email]"/>

        <label>Phone number</label>
        <input type="text" name="enquiry[phone]"/>

        <label>Which course are you enquiring about?</label>
        <select name="enquiry[courseId]">
            <?php foreach ($courses as $course) { ?>
            <option value="<?= $course->courseId ?>"> <?=$course->title ?></option>
            <?php } ?>
        </select>

        <label>What do you want to ask?</label>

        <textarea name="enquiry[text]"></textarea>

        <input type="submit" name="submit" value="Submit" />


    </form>

<?php
require "foot.html.php";
?>

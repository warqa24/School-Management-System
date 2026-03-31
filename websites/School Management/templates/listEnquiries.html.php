<!-- This is the html layout for the admin's enquiries page !-->

<h1>Manage Enquiries</h1>
<a href="/enquiries/list?status=Pending">Pending Enquiries</a>
<a href="/enquiries/list?status=Responded">Responded Enquiries</a>

<?php 
foreach ($enquiries as $enquiry) { ?>

    <div>
        <p>Name: <?=$enquiry->name ?></p>
        <p>Email: <?=$enquiry->email ?></p>
        <p>Phone: <?=$enquiry->phone ?></p>
        <p>Course: <?=$courseNames[$enquiry->courseId] ?? '' ?></p>
        <p>Question: <?=$enquiry->text ?></p>
        <p>Status: <?=$enquiry->status ?></p>

        <?php 
        if ($enquiry->status == 'Responded') { ?>
            <p>Responded By:
                <?= $userNames[$enquiry->userId] ?? '' ?>
            </p>
        <?php } ?>
        
        <?php 
        if($enquiry->status == 'Pending') { ?>
            <form action="/enquiries/respondedEnquiries" method="post">
                <input type="hidden" name="enquiryId" value="<?= $enquiry->enquiryId ?>">
                <input type="submit" name="submit" value="Mark Responded">
            </form>
        <?php } ?>

        <br>
        
    </div>
<?php } ?>

<a href="/subjects/home">Go Back</a>



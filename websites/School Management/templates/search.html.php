<!-- This is the html layout for search page !-->

<form action="/courses/searchCourse/" method="get">
            
        <label>Subject:</label>
        
        <select name="subjectId">
            <option value="">Any</option>
            <?php foreach($subjects as $subject) { ?>
                <option value="<?= $subject->subjectId ?>"> <?= $subject->subjectName ?></option>
            <?php } ?> 
        </select>

        <label>Type:</label>
        <select name="type">
            <option value="">Any </option>
            <option value="MSc">MSc</option>
            <option value="BSc">BSc</option>
            <option value="MA">MA</option>
            <option value="BA">BA</option>
        </select>

        

        <label>Duration:</label>

        <label>Minimum year</label>
        <input type="number" name="min_year">

        <label>Maximum year</label>
        <input type="number" name="max_year">

        <label>Can be Completed Part Time</label>
        <select name="partTime">
            <option value="">Any</option>
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>

        <input type="submit" name="submit" value="Search">

        <?php 
        if (!empty($courses)) {
            foreach ($courses as $course) { ?>
                <p> <?= $course->title ?> </p>

            <?php } 
            } 
            ?>
        
        
    </form> 

    <div>
        <?php for ($i = 1; $i <= 5; $i++) { 
            echo '<a href="/courses/searchCourse?subjectId=' . $subjectId
            . '&type=' . $type . '&min_year=' . $min_year
            . '&max_year=' . $max_year . '&partTime=' . $partTime
            . '&page=' . $i . '">' . $i . ' ' . '</a>'; 
            
            }
            ?>
            
    </div>

    <br>

    <a href="/subjects/home">Go Back</a>

<style>
    label, p {width: 200px; clear: left; margin-bottom: 10px; display: block;}
    select {clear: left; margin-bottom: 10px; float: left;}
    input {float: left; margin-bottom: 10px;}

    input[type="submit"] {
        clear: left;
        margin-top: 10px;
    }

    form {
        overflow: hidden;
    }

</style>
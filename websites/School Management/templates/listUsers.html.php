<!-- This is the html layout for managing users page !-->
 
<h1>Manage Users</h1>

<h2>Add User</h2>

<form action="/users/edit" method="post">

<input type="hidden" name="user[id]" value="<?= $editRecord->id ?? '' ?>">
    <label>Username</label>
    <input type="text" name="user[username]" value="<?= $editRecord->username ?? '' ?>">

    <label>Password</label>
    <input type="password" name="user[password]">

    <label>Role</label>
    <input type="text" name="user[userRole]" value="<?= $editRecord->userRole ?? '' ?>">

    <input type="submit" value="Add User">
</form>

<h2>View All Users</h2>

<?php foreach($records as $user) { ?>
<blockquote class="view-users">
    <strong>Username:</strong> <?=$user->username?> <br>

    <strong>Role:</strong> <?=$user->userRole?>
    
    <?php
    if ($user->userRole !== 'superadmin') { ?>

        <a href="/users/edit?id=<?=$user->id?>">Edit</a>
	    <form action="/users/delete" method="post">
		    <input type="hidden" name="id" value="<?=$user->id?>">
		    <input type="submit" value="Delete">
	    </form>

    <?php } ?>
	
</blockquote>
<?php } ?>

<a href="/login/logout">Logout</a>

<style>
    label {width: 200px; clear: left; margin-bottom: 10px; display: block;}
    input {float: left; margin-bottom: 10px;}

    input[type="submit"] {
        clear: left;
        margin-top: 10px;
    }

    form {
        overflow: hidden;
    }

    .view-users {
        clear: both;
        padding: 10px;
        margin: 5px;
    }

    .view-users strong {
        display: inline-block;
        margin-right: 10px;
    }

    
    .view-users form, a{
        margin-top: 5px;
        margin-left: 15px;

    }
</style>

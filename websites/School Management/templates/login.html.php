<!-- This is the html layout for login page !-->

<form action="/login/showLogin" method="POST">
    <label>Username</label>
    <input type="text" name="username">
    <label>Password</label>
    <input type="password" name="password">

    <input type="submit" value="Log in" name="submit">

    <?php if (!empty($error)) { ?>
        <p><?= $error ?> </p>
    <?php } ?>

</form>

<style>
    label, input {
        display: block;
        margin-top: 10px;
    }

</style>
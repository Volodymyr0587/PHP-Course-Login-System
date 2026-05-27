<?php
require_once "include/session.inc.php";
require_once "include/register_view.inc.php";

if (isset($_SESSION["user_id"])) {
    header("Location: home.php");
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <form action="include/register.inc.php" method="post">
            <h1>Register</h1>
            <input type="email" name="email" id="email" placeholder="Email">
            <input type="text" name="username" id="username" placeholder="Username">
            <input type="password" name="password" id="password" placeholder="Password">
            <button type="submit">Register</button>
            <div class="change">
                <p>Already have an account?</p>
                <a href="login.php">Login</a>
            </div>
            <?php displayError(); ?>
        </form>
    </body>

</html>
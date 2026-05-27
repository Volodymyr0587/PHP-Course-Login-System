<?php
require_once "include/session.inc.php";
require_once "include/login_view.inc.php";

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
        <form action="include/login.inc.php" method="post">
            <h1>Login</h1>
            <input type="email" name="email" id="email" placeholder="Email">
            <input type="password" name="password" id="password" placeholder="Password">
            <button type="submit">Login</button>
            <div class="change">
                <p>Don't have an account?</p>
                <a href="index.php">Register</a>
            </div>
            <?php displayError(); ?>
        </form>
    </body>

</html>
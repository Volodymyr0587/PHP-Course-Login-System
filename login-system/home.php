<?php
require_once "include/session.inc.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <h1>Home</h1>

        <form action="include/logout.inc.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </body>

</html>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pwd = $_POST['password'];

    require_once "dbh.inc.php";
    require_once "session.inc.php";
    require_once "login_model.inc.php";
    require_once "login_contr.inc.php";

    try {
        if (isEmpty($email, $pwd)) {
            saveError("All fields required");
        }

        $user = getUser($pdo, $email);
        if (!$user) {
            saveError("This credentials do not match our records.");
        }

        if (invalidPassword($pwd, $user["pwd"])) {
            saveError("This credentials do not match our records.");
        }
        $_SESSION["user_id"] = $user["id"];
        session_regenerate_id(true);
        header("Location: ../home.php");
        exit;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        exit;
    }
}

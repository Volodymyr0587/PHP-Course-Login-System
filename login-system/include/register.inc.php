<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $pwd = $_POST['password'];

    require_once "dbh.inc.php";
    require_once "session.inc.php";
    require_once "register_model.inc.php";
    require_once "register_contr.inc.php";

    try {
        if (isEmpty($email, $username, $pwd)) {
            saveError("All fields required");
        }

        if (invalidEmail($email)) {
            saveError("Invalid email address");
        }

        if (emailInUse($pdo, $email)) {
            saveError("Email in use");
        }

        $userId = createUser($pdo, $email, $username, $pwd);
        $_SESSION["user_id"] = $userId;
        session_regenerate_id(true);
        header("Location: ../home.php");
        exit;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        exit;
    }
}
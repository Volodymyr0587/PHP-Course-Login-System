<?php

function isEmpty($email, $username, $pwd)
{
    return empty($email) || empty($username) || empty($pwd);
}

function invalidEmail($email)
{
    return !filter_var($email, FILTER_VALIDATE_EMAIL);
}

function saveError($msg)
{
    $_SESSION["register_error"] = $msg;
    header("Location: ../index.php");
    exit;
}
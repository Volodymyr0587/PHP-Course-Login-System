<?php

function isEmpty($email, $pwd)
{
    return empty($email) || empty($pwd);
}

function saveError($msg)
{
    $_SESSION["login_error"] = $msg;
    header("Location: ../login.php");
    exit;
}

function invalidPassword($pwd, $hashedPassword)
{
    return !password_verify($pwd, $hashedPassword);
}
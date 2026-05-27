<?php

function emailInUse(PDO $pdo, $email)
{
    $query = "SELECT email FROM users WHERE email = :email LIMIT 1;";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":email", $email);
    $stmt->execute();
    $result = $stmt->fetchColumn();
    return (bool) $result;
}

function createUser(PDO $pdo, $email, $username, $pwd)
{
    $query = "INSERT INTO users (email, username, pwd)
    VALUES (:email, :username, :pwd);";
    $hashedPassword = password_hash($pwd, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":username", $username);
    $stmt->bindValue(":pwd", $hashedPassword);
    $stmt->execute();

    return $pdo->lastInsertId();
}
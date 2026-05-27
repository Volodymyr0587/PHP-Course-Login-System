<?php

function getUser(PDO $pdo, $email)
{
    $query = "SELECT * FROM users WHERE email = :email LIMIT 1;";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":email", $email);
    $stmt->execute();
    $result = $stmt->fetch();

    return $result;
}

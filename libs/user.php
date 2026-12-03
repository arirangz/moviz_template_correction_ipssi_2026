<?php

function loginUser(PDO $pdo, string $email, string $password):bool
{
    // Récupérer l'utilisateur
    $query = $pdo->prepare("SELECT * FROM user WHERE email = :email");
    $query->bindValue(":email", $email);
    $query->execute();

    $user = $query->fetch(PDO::FETCH_ASSOC);

    // Si l'utilisateur existe et que le mot est bon
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["nickname"] = $user["nickname"];
        return true;
    } else {
        return false;
    }
}

function addUser(PDO $pdo, string $nickname, string $email, string $password):bool
{
    $query = $pdo->prepare("INSERT INTO user (nickname, email, password) VALUES(:nickname, :email, :password)");

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query->bindValue(":nickname", $nickname);
    $query->bindValue(":email", $email);
    $query->bindValue(":password", $password);

    return $query->execute();

}
<?php

function loginUser(PDO $pdo, string $email, string $password):bool
{
    // Récupérer l'utilisateur
    $query = $pdo->prepare("SELECT * FROM user WHERE email = :email");
    $query->bindValue(":email", $email);
    $query->execute();

    $user = $query->fetch(PDO::FETCH_ASSOC);

    // Si l'utilisateur existe
    if ($user) {
        return true;
    } else {
        return false;
    }
}
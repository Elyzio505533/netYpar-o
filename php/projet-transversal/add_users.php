<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('./bdd.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firsname = trim($_POST['firsname']);
    $lastname  = trim($_POST['lastname']);
    $birthday  = trim($_POST['birthday']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);

    if (empty($password)) {
        die("Erreur : le mot de passe ne peut pas être vide !");
    }


    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("
        INSERT INTO PROJECT1 (lastname, firsname, birthday, email, password)
        VALUES (?, ?, ?, ?, ?)
    ");

    if ($stmt === false) {
        die("Erreur prepare : " . $mysqli->error);
    }

    $stmt->bind_param("sssss", $lastname, $firsname, $birthday, $email, $passwordHash);
    $stmt->execute();

 
    header("Location: connexion.php?success=1");
    exit();
}
?>

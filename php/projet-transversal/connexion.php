<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('./bdd.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $mysqli->prepare("SELECT * FROM PROJECT1 WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_firsname'] = $row['firsname'];
            $_SESSION['user_lastname'] = $row['lastname'];


            header("Location: pageAccueil.php");
            exit();
        } else {
            $error = "Mot de passe incorrect";
        }
    } else {
        $error = "Utilisateur non trouvé";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="inscription_connexion.css">
</head>
<body>
    <h1>CONNEXION</h1>
        <?php if(isset($error)) echo "<p>$error</p>"; ?>
            <form method="POST">
                <label>Email :</label>
                <input  id="email"type="email" name="email" required>
                <label>Mot de passe :</label>
                <input  id="password" type="password" name="password" required>
                <input type="submit" value="SE CONNECTER"id="s">
                <a href="inscription.php" >S'inscrire ?</a>
             </form>
</body>
</html>

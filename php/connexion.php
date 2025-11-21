<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            display:flex;
            flex-direction: column;
            gap:60px; border: 3px solid rgba(0, 0, 0, 1);
            width: 500px; margin: 0px auto;
            border-radius: 30px;
            align-items: center;
         }
     footer {
  display: flex;
  justify-content: center;
}

  
    </style>
</head>
<body>
    <?php 
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1) Connexion à la base
    $mysqli = new mysqli("localhost", "root", "", "database_cours");

    // Vérification des erreurs
    if ($mysqli->connect_error) {
        die("Erreur de connexion : " . $mysqli->connect_error);
    }

    // 2) Récupérer données du formulaire
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 3) Requête préparée sécurisée
    $stmt = $mysqli->prepare("SELECT * FROM STUDENT WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    // 4) Vérifier le résultat
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<p>Connexion réussie : " . $row['email'] . "</p>";
    } else {
        echo "Pas d'utilisateur";
    }

    $stmt->close();
    $mysqli->close();
}
    ?>
     <h1>CONNEXION</h1>
    <form method="POST">
        <br>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
    
       <input type="submit" value="SE CONNECTER" >
       <a href="inscription.php">S'inscrire ?</a>
        <br>
    </form>
    
</body>
</html>
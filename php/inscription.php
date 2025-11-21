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
    <?php include('./users.php'); ?>
     <h1>INSCRIPTION</h1>
    <form action="add_users.php" method="POST">
        <br>
        <label for="firsname">Prénom :</label>
        <input type="text" id="firsname" name="firsname" required>
        <label for="lastname">Nom :</label>
        <input type="text" id="lastname" name="lastname" required>
        <label for="birthdate">Age :</label>
        <input type="date" id="birthdate" name="birthday" required>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
        
       
       
        <input type="submit" value="S'INSCRIRE" >
        <br>
    </form>
</body>
</html>
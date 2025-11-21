<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription</title>
    <link rel="stylesheet" href="inscription_connexion.css">
</head>
<body>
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
            <input type="submit" value="S'INSCRIRE" id="s" >
            <br>
        </form>
    <footer>
        <div id="footer">
            <div id="color">
                <div id="image">
                    <img src="logo3.png" alt="logo projet" width="300px";height="300  px" >
                </div>

                <div class="coords">
                    <h2 id="text">Coordonnées</h2>
                        <div class="coord">
                            <p>
                                elyziojanvieraubry@gmail.com <br>
                                Chef de projet
                            </p>

                            <p>
                                Complex-fit <br>
                                Entreprise en constante évolution
                            </p>

                            <p>
                                Guillaume Bouet <br>
                                fondateur de Complex-fit
                            </p>
                        </div>
                    <a href="https://www.google.com/maps/place/P%C3%B4le+Formation+58-89+Auxe
                     rre+%2F+Maison+de+l'Entreprise/@47.8216884,3.5848884,650m/data=!3m2!1e3!4b1!4m6
                    !3m5!1s0x47ee4f74753c237f:0xa6cfa67fb5102a1!8m2!3d47.8216884!4d3.5848884!16s%
                    2Fg%2F11b6dgk8n2?entry=ttu&g_ep=EgoyMDI1MTAyOS4yIKXMDS
                    oASAFQAw%3D%3D" class="a">6 Route de Moneteau 89000 Auxerre</a>
                    <a href="pageMentionsLegales.html" class="a">Mentions Légales</a>
                </div>
            </div>
        </div>
  </footer>
</body>
</html>
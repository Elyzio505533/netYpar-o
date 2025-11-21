<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('./bdd.php');



$isConnected = isset($_SESSION['user_email']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="projetTransversale.css">
</head>
<body>
    <nav class="crumbs">
        <ul id="a">
            <li class="crumbs"><p>Présent dans de nombreuses villes de France</p>
            <li class="crumbs"><p>S'entrainer 24h/24 7j/7</p>
            <li class="crumbs">
            <?php 
            if ($isConnected): 
                $firsname = isset($_SESSION['user_firsname']) ? $_SESSION['user_firsname'] : '';
                $lastname  = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : '';
                echo "<p> " . htmlspecialchars($firsname) . " " . htmlspecialchars($lastname) . "</p>";
            else:
                echo '<p style="color:red;" >Vous n’êtes pas connecté</p>';
            endif; 
            ?>
            </li>
          
            <li class="crumbs"><a href="connexion.php" class="d">Mon espace</a></li>
            <li class="crumbs"><a href="deconnexion.php" class="d">Déconnexion</a></li>
            <li class="crumbs">
        </ul>
      
        <ul>
            <li class="crumbs"><a href="pageAccueil.php"><img src="logo3.png" alt="logo entreprise" width="100px"
            ;height="100px" ></a></li>
            <li class="crumbs"><div class="menu-container" tabindex="0">
            <span class="menu-label">Où nous trouver ?</span>
            <div class="menu-options">
                <a href="paris.php">Paris</a>
                <a href="lyon.php">Lyon</a>
                <a href="rouen.php">Rouen</a>
                <a href="marseille.php">Marseille</a>
                <a href="lille.php">Lille</a>
            </div>
            </li>

            <li class="crumbs"><a href="tarif.php" class="d">Tarifs</a></li>
            <li class="crumbs"><a href="boutique.php">Boutique </a></li>
            <li class="crumbs"><a href="contact.php">Contact </a></li>
            <li button class="favorite styled" type="button">
            <a href="inscription.php"id="v">S'INSCRIRE</a></button></li>
        </ul>
    </nav>
  <div class="gauche">
    <blockquote cite="https://run-motion.com/citations-sport-motivation
    /#:~:text=%C2%AB%20La%20comp%C3%A9tition%20sportive%20est%20une,gra
    nde%20course%20de%20la%20vie.%20%C2%BB&text=%C2%AB%20Si%20les%20olympiad
    es%20restent%20toujours,est%20un%20d%C3%A9fi%20en%20soi.%20%C2%BB&tex
    t=%C2%AB%20Deux%20choses%20comptent%20%3A%20gagner%20et,n'a%20aucun%2
    0int%C3%A9r%C3%AAt.%20%C2%BB">
      <p>
         Le sport va chercher la peur pour la dominer,
          la fatigue pour en triompher, la difficulté pour la vaincre.
      </p>
    </blockquote>

    <p>—Pierre de Coubertin, <cite>fondateur des Jeux Olympiques modernes</cite></p>
  </div>
  
  <div class="droite">
    <blockquote cite="https://run-motion.com/citations-sport-motivation
    /#:~:text=%C2%AB%20La%20comp%C3%A9tition%20sportive%20est%20une,gra
    nde%20course%20de%20la%20vie.%20%C2%BB&text=%C2%AB%20Si%20les%20olympiad
    es%20restent%20toujours,est%20un%20d%C3%A9fi%20en%20soi.%20%C2%BB&tex
    t=%C2%AB%20Deux%20choses%20comptent%20%3A%20gagner%20et,n'a%20aucun%2
    0int%C3%A9r%C3%AAt.%20%C2%BB">
      <p>
         Je ferai taire les sceptiques grâce à mon travail acharné.
          Et personne ne m’empêchera de prouver ma valeur.
      </p>
    </blockquote>

    <p>—Kenenisa Bekele, <cite> recordman du monde du 5000m et 10 000m</cite></p>
  </div>
  
  <div class="gauche">
    <blockquote cite="https://run-motion.com/citations-sport-motivation
    /#:~:text=%C2%AB%20La%20comp%C3%A9tition%20sportive%20est%20une,gra
    nde%20course%20de%20la%20vie.%20%C2%BB&text=%C2%AB%20Si%20les%20olympiad
    es%20restent%20toujours,est%20un%20d%C3%A9fi%20en%20soi.%20%C2%BB&tex
    t=%C2%AB%20Deux%20choses%20comptent%20%3A%20gagner%20et,n'a%20aucun%2
    0int%C3%A9r%C3%AAt.%20%C2%BB">
      <p>
        Gagner, ce n’est pas finir en première position. Ce n’est pas battre les autres.
        Gagnerc’est se vaincre soi-même. Vaincre notre corps, nos limites et nos peurs.
        Gagner, c’est se dépasser soi-même et transformer les rêves en réalité.
      </p>
    </blockquote>

    <p>—Kilian Jornet, <cite> ultra traileur, vainqueur de l’UTMB</cite></p>
  </div>

  <div class="droite">
    <blockquote cite="https://run-motion.com/citations-sport-motivation
    /#:~:text=%C2%AB%20La%20comp%C3%A9tition%20sportive%20est%20une,gra
    nde%20course%20de%20la%20vie.%20%C2%BB&text=%C2%AB%20Si%20les%20olympiad
    es%20restent%20toujours,est%20un%20d%C3%A9fi%20en%20soi.%20%C2%BB&tex
    t=%C2%AB%20Deux%20choses%20comptent%20%3A%20gagner%20et,n'a%20aucun%2
    0int%C3%A9r%C3%AAt.%20%C2%BB">
      <p>
          Baisser les bras dans une compétition sous prétexte qu’on
           ne peut terminer premier est incompatible avec l’esprit du sport.
      </p>
    </blockquote>

    <p>—Eric Tabarly, <cite> navigateur français, extrait de Mémoires du large</cite></p>
  </div>

  <div class="gauche">
    <blockquote cite="https://run-motion.com/citations-sport-motivation
    /#:~:text=%C2%AB%20La%20comp%C3%A9tition%20sportive%20est%20une,gra
    nde%20course%20de%20la%20vie.%20%C2%BB&text=%C2%AB%20Si%20les%20olympiad
    es%20restent%20toujours,est%20un%20d%C3%A9fi%20en%20soi.%20%C2%BB&tex
    t=%C2%AB%20Deux%20choses%20comptent%20%3A%20gagner%20et,n'a%20aucun%2
    0int%C3%A9r%C3%AAt.%20%C2%BB">
      <p>
         Je suis un guerrier et un insatisfait permanent, c’est ça l’apanage du champion.
      </p>
    </blockquote>

    <p>—André Panza, <cite> champion de sports de combat</cite></p>
  </div>

  <div class="droite">
    <blockquote cite="https://run-motion.com/citations-sport-motivation
    /#:~:text=%C2%AB%20La%20comp%C3%A9tition%20sportive%20est%20une,gra
    nde%20course%20de%20la%20vie.%20%C2%BB&text=%C2%AB%20Si%20les%20olympiad
    es%20restent%20toujours,est%20un%20d%C3%A9fi%20en%20soi.%20%C2%BB&tex
    t=%C2%AB%20Deux%20choses%20comptent%20%3A%20gagner%20et,n'a%20aucun%2
    0int%C3%A9r%C3%AAt.%20%C2%BB">
      <p>
         On apprend plus de ses propres défaites que des défaites des autres.
      </p>
    </blockquote>

    <p>—Monica Seles, <cite>, tenniswoman américaine vainqueur de 9 titres du Grand Chelem</cite></p>
  </div>
  <div id="phrase_de_fin">
    <p id="i">
      Plus vite, plus haut, plus fort
    </p>
    <p id="fin_mot">
      ENSEMBLE
    </p>
  </div>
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


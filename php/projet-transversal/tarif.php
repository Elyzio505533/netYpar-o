<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}




$isConnected = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarifs</title>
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
            <li class="crumbs"><a href="pageAccueil.php"><img src="logo3.png" alt="logo entreprise" width="100px";height="100px" ></a></li>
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
    <div id="tarifs">
    <ul class="tarifs">
    <li><h2>Second Prix</h2></li>
    <li class="euro">€19.99</li>
    <li>/4 semaines</li><br>
    <li>Accès illimité à tout les clubs de France !</li><br>
    <li>S'entraîner à tout momments dans <br> nos clubs ouvers 24h/24 7j/7 !</li><br>
    <li>€10.00 de frais d'inscriptions</li><br>
    <li><button class="btn">SECOND PRIX</button></li>
        </ul>

        <ul class="tarifs">
            <li><h2>Prix Standard</h2></li>
            <li class="euro">€25.99</li>
            <li>/4 semaines</li><br>
            <li>Tout les avantages de SECOND PRIX avec:</li><br>
            <li>Invitez un(e) ami(e) chaques semaines !</li><br>
            <li>Utilisation illimitée des fauteuils de massages</li><br>
            <li>€5.00 de frais d'inscriptions</li><br>
            <li><button class="btn">Prix standard</button></li>
        </ul>

        <ul class="tarifs"> 
            <li><h2>Prix Élite</h2></li>
            <li class="euro">€34.99</li>
            <li>/4 semaines</li><br>
            <li>Tout les avantages de PRIX STANDARD avec:</li><br>
            <li>Invitez toujour un(e) ami(e) !!!><br>
            <li>€10.00 de frais d'inscriptions</li><br>
            <li><button class="btn">Choisir Comfort</button></li>
        </ul>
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
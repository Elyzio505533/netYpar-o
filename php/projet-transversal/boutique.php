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
    <title>Boutique</title>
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
            <li><h2>Sac du Club</h2></li>
            <li ><img src="images/sac.png" alt="Sac complexe-Fit" width="300px" height="350px"; ></li>
            <li>Noir unis, ce qui lui donne un aspect<br> sobre et élégant</li><br>
            <li>Le sac a une forme classique de sac à dos,<br> avec des lignes épurées et un design<br> minimaliste.</li><br>
            <li class="euro">€37.99</li><br>
            <li><button class="btn">ACHETER</button></li>
        </ul>

        <ul class="tarifs">
            <li><h2>Élastiques</h2></li>
            <li ><img src="https://unistrength.fr/764-large_default/bandes-elastiques-uni-strength-training-band.jpg" 
            alt="Élastique de musculation" width="300px" height="350px"></li>
            <li>Disponible sous différentes couleurs: <br>orange, bleu, vert,violet, noir, rouge.</li><br>
            <li>Avec ces différentes gammes, vous pourrez <br>adapter votre travail comme vous<br> le souhaitez.</li><br>
            <li class="euro">€14.99</li><br>
            <li><button class="btn">ACHETER</button></li>
        </ul>

        <ul class="tarifs">
            <li><h2>Banc de musculation</h2></li>
            <li ><img src="https://img.aosomcdn.com/100/product/2023/12/21/v87a5c18c8b519bb4.jpg" 
            alt="banc de musculation" width="300px" height="350px"; ></li>
            <li>Ce tout en un parfaitemet équiper<br> vous fera vous sentir comme dans<br> une vrai salle de sport.</li><br>
            <li>Ce banc de musculation vous emmènera<br> jusqu'au bout de vos limites.</li><br>
            <li class="euro">€697.99</li><br>
            <li><button class="btn">ACHETER</button></li>
        </ul>

        <ul class="tarifs">
            <li><h2>Halthères 10kg</h2></li>
            <li ><img src="https://m.media-amazon.com/images/I/61HdMoi9eYL._AC_UF1000,1000_QL80_.jpg" 
            alt="altère de 10kg" width="300px" height="350px"; ></li>
            <li>Des poids noirs avec un alliage en métal.</li><br>
            <li>bon ajustement du poigner. </li><br>
            <li class="euro">€26.99</li><br>
            <li><button class="btn">ACHETER</button></li>
            </ul>

        <ul class="tarifs">
            <li><h2>Haltères 5kg</h2></li>
            <li ><img src="https://m.media-amazon.com/images/I/41E9eRXPRSL._AC_UF1000,1000_QL80_.jpg" 
            alt="Sac complexe-Fit" width="300px" height="350px"; ></li>
            <li>Des poids noirs avec un alliage en métal.</li><br>
            <li>bon ajustement du poigner.</li><br>
            <li class="euro">€22.99</li><br>
            <li><button class="btn">ACHETER</button></li>
        </ul>

        <ul class="tarifs">
            <li><h2>Halthères 2kg</h2></li>
            <li ><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQjCzfW1sihc3h9LM0Sp1uPgZnCySFd_enpMw&s" 
            alt="Sac complexe-Fit" width="300px" height="350px"; ></li>
            <li>Des poids noirs avec un alliage en métal.</li><br>
            <li>bon ajustement du poigner.</li><br>
            <li class="euro">€18.99</li><br>
            <li><button class="btn">ACHETER</button></li>
        </ul>
    </div>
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
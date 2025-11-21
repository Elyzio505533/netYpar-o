<?php
function capital(string $a){
    switch ($a) {
    case "France" :
        echo "Paris";
        break;
    case "Allemagne":
        echo "Berlin";
        break;
    case "Italie":
        echo "Rome";
        break;
    case "Maroc" :
        echo "Rabat";
        break;
    case "Espagne":
        echo "Madrid";
        break;
    case "Portugal":
        echo "Lisbonne";
        break;
        case "Angleterre" :
        echo "Londres";
        break;
    default :
        echo "inconnu";
    
   
};
};
capital("Angleterre")


?>
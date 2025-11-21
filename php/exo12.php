<?php
function compter(string $a){
    $voyelles=["a","e","i","o","u","y"];
    $compteur=0;
    $a = strtolower($a);
    foreach (str_split($a) as $lettre){
        if (in_array($lettre,$voyelles)) {
            $compteur++;
        }
    }
    echo($compteur);
}
compter("Créez une fonction qui compte et affiche le nombre de voyelles dans cette phrase");
?>
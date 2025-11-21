<?php

function  remplacerLesLettres(string $a){
    $a = strtolower($a);
echo str_replace(["e","o","i"], ["3","0","1"], $a);
}
remplacerLesLettres("Anticonstitutionnellement");
?>
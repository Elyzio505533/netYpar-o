<?php
function factorielle($a){
    $n=1;
    for ($i=1; $i<=$a;$i++){
        $n*=$i;
    };
   echo ($n);
};

factorielle(4);



?>
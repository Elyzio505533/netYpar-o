<?php
function premierElementTableau(array $a){
if (empty($a)){
    return null;
    
}
return $a[0];

};
echo(premierElementTableau(["bonjour", 2,5,"Intéligrnt"]));

?>
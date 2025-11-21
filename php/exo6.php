<?php
function verificationPassword(string $a){
return strlen($a)>=8;

};
echo(verificationPassword("Elyzio babababa"));

?>
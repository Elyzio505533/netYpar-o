<?php
function listHTML(string $title, array $fruits){
echo"<h3>$title</h3>";
"<ul>";
foreach($fruits as $fruit){
    echo "<li>$fruit</li>";
};
"</ul>";
};

listHTML("Fruits",["banane","fraise", "pomme"]);
listHTML("Capitales",["Paris","Madrid", "Washington"]);
?>
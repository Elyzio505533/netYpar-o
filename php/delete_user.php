<?php
include("./bdd.php");
echo("<h1>Les utilisateurs</h1>");
$id=intval($_GET['user']);
$result = $mysqli->prepare("DELETE FROM STUDENT WHERE id=?;");
$result->bind_param("i", $id);
$result->execute();
$result=$result->get_result();

echo("C'est supprimé")

?>

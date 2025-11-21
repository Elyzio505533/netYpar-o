<?php
include("./bdd.php");
echo("<h1>Les utilisateurs</h1>");
$id=intval($_GET['user']);
$result = $mysqli->prepare("SELECT * FROM STUDENT WHERE id=?;");
$result->bind_param("i", $id);
$result->execute();
$result=$result->get_result();

if ($result->num_rows > 0) {
        $row = $result->fetch_array(MYSQLI_ASSOC);
        $firsname = $row['firsname'];
        $lastname = $row['lastname'];
        $age = $row['birthday'];
        $email = $row['email'];
        echo "<p>$lastname | $firsname | $age | $email</p>";
} else {
    echo "Pas d'utilisateur";
}
?>

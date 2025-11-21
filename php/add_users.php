<?php
include('./bdd.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lastname = $_POST['lastname'];
    $firsname = $_POST['firsname'];
    $birthday = $_POST['birthday'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $request = $mysqli->prepare("INSERT INTO `STUDENT` VALUES (NULL, ?, ?, ?, ?,?, NULL);");
    echo $mysqli->error;
    $request->bind_param("sssss", $lastname, $firsname, $birthday,$email,password_hash($password, PASSWORD_DEFAULT));

    if ($request->execute()) {
        echo "Nouvel utilisateur $firsname $lastname ajouté !";
    } else {
        echo "Nouvel utilisateur $firsname $lastname pas ajouté wtf !";
    }
    $request->close();
}
?>
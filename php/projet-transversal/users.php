<?php
include("./bdd.php");
echo("<h1>Les utilisateurs</h1>");
?>
<table>
    <thead>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Age</th>
        <th>Email</th>
        <th>Mot de passe</th>
        <th>Actions</th>
    </thead>
<tbody>
<?php 
$result = $mysqli->query("SELECT * FROM STUDENT;");

if ($result->num_rows > 0) {
    while ($user = $result->fetch_assoc()) {
        $id = $user['id'];
        $firsname = $user['firsname'];
        $lastname = $user['lastname'];
        $age = $user['birthday'];
        $email = $user['email'];
        $password = $user['password'];
        echo "<tr>
        <td>$firsname</td>
        <td>$lastname</td>
        <td>$age</td>
        <td>$email</td>
        <td>$password</td>
        <td class='action-buttons'>
            <a href='see_user.php?user=" . $id . "' class='btn'>Voir</a>
            <a href='update_user.php?user=" . $id . "' class='btn edit'>Modifier</a>
            <a href='delete_user.php?user=" . $id . "' class='btn delete'>Supprimer</a>
        </td>
        </tr>";
    };
} else {
    echo "Pas d'utilisateur";
}
?>
</tbody>
</table>

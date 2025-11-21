<?php
$password = "test123"; // mot de passe que tu veux tester
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Mot de passe : $password <br>";
echo "Hash : $hash <br>";

if (password_verify("test123", $hash)) {
    echo "✅ Vérification réussie !";
} else {
    echo "❌ Échec de la vérification !";
}
?>

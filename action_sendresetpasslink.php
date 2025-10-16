<?php
session_start();

require_once('Db.php');


$conn = getconnexion(); //Cette methode est definie dans Db.php
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    //Vérifier si l'utilisateur existe
    $sql = "SELECT * FROM utilisateur WHERE useremail=?";

    $statement = $conn->prepare($sql);

    $statement->execute([$email]);
    $user = $statement->fetch();

    if ($user) {

        // Générer un token
        $token = bin2hex(random_bytes(32));
        $expire = date('Y-m-d H:i:s', time() + 3600); // 1 heure de validité

        // Stocker le  token dans la base de données
        $stmt = $conn->prepare("INSERT INTO reset_tokens (user_email, token, expire_at) VALUES (?, ?, ?)");
        $stmt->execute([$user['useremail'], $token, $expire]);

        $resetLink = "https://alertbook.org/reinitialiser.php?token=$token";
    }
}

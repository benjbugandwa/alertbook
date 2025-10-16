<?php



require_once('Db.php');

require_once('mailer.php');

$email = $_POST['email'];

$token = bin2hex(random_bytes(16));



$token_hash = hash("sha256", $token);

$expiry = date("Y-m-d H:i:s", time() + 60 + 30);







if (isset($_POST['resetpass'])) {



    $conn = getconnexion(); //Cette methode est definie dans Db.php

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



    $sql = "UPDATE  utilisateur

SET

        reset_token_hash=:reset_token_hash,

        reset_token_expires_at=:reset_token_expires_at

 WHERE useremail =:email";





    $statement = $conn->prepare($sql);



    $statement->bindParam(':reset_token_hash', $token_hash);

    $statement->bindParam(':reset_token_expires_at', $expiry);

    $statement->bindParam(':email', $email);



    $stmt = $statement->execute();



    if ($statement->execute()) {



        $mail->setFrom('alertbookclusterprotection@gmail.com');

        $mail->addAddress($email);

        $mail->Subject = "Réinitialisation de votre mot de passe";

        $mail->Body = <<<END

        <h2>Bonjour !</h2>
        Cliquez <a href="https://alertbook.org/reset_password.php?token=$token">ici</a> pour choisir un autre mot de passe

    END;



        try {

            $mail->send();
            $_SESSION['message'] = 'Un message vous a été envoyé. Vérifier votre boîte email';

            header('location:form_login.php');
        } catch (Exception $e) {
            $_SESSION['message'] = 'Une erreur est survenue';
            header('location:form_error.php');
        }
    }
}

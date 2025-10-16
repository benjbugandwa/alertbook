<?php

require_once('Db.php');

require_once('mailer.php');

$token = $_POST["token"];

$password = $_POST["password"];



$token_hash = hash("sha256", $token);







$current_date = date('Y-m-d H:i:s');

//$current_date=strtotime($date);



if (isset($_POST['resetbtn'])) {



    $conn = getconnexion(); //Cette methode est definie dans Db.php

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



    $statment = $conn->prepare(

        "SELECT * FROM utilisateur WHERE  reset_token_hash=?"







    );



    //Execution de la requete

    $result = $statment->execute([$token_hash]);



    $user = $statment->fetch();



    if ($user === null) {

        die("le jeton de securité n'est pas valide");
    }

    if (strtotime($user["reset_token_expires_at"]) <= time()) {

        die("le jeton de securité a expiré");
    }



    //Validation du mot de passe

    if (strlen($_POST['password']) < 8) {
        die("Le mot de passe doit avoir au moins 8 caractères");
    }

    if (!preg_match("/[a-z]/i", $_POST['password'])) {
        die("Le mot de passe doit contenir au moins  une lettre");
    }

    if (!preg_match("/[0-9]/", $_POST['password'])) {
        die("Le mot de passe doit contenir au moins  un chiffre");
    }



    if ($_POST['password'] !== $_POST['password_confirmation']) {
        die("Les mots de passe ne correspondent pas");
    }

    $email = $user['useremail'];



    $sql = "UPDATE  utilisateur

              SET

                user_password=:user_password,                

                passwordchanged_date=:passwordchanged_date

            WHERE useremail =:email";







    $con = getconnexion(); //Cette methode est definie dans Db.php

    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);





    $update_statement = $con->prepare($sql);



    $update_statement->bindParam(':user_password', $password);

    $update_statement->bindParam(':passwordchanged_date', $current_date);

    $update_statement->bindParam(':email', $email);



    $result = $update_statement->execute();

    $count = $update_statement->rowCount();



    if ($count > 0) {



        // $_SESSION['code_alerte']=$codealerte;

        header('location:form_login.php');
    } else {

        $_SESSION['message'] = 'Impossible de modifier le mot de passe. Une erreur est survenue. Contactez votre administrateur';

        header('location:form_error.php');
    }
}

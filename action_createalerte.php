<?php

require_once('Db.php');
is_superviseur();

require_once('mailer.php');


if (isset($_POST['save'])) {

    session_start();

    $currentDateTime = new DateTime('now');

    function gererateRandom()

    {

        $result = mt_rand(1000, 9999);

        return strval($result);
    }



    function getYear($pdate)
    {

        $date = DateTime::createFromFormat("Y-m-d", $pdate);

        return $date->format("Y");
    }



    function getMonth($pdate)
    {

        $date = DateTime::createFromFormat("Y-m-d", $pdate);

        return $date->format("m");
    }



    function getDay($pdate)
    {

        $date = DateTime::createFromFormat("Y-m-d", $pdate);

        return $date->format("d");
    }



    //Ces deux lignes Permettent de generer un identifiant unique de 8 chiffres

    $id = hexdec(uniqid()); // returns a 13 digit number

    $id = substr($id, -8); // takes the last 8 digits



    // $annee=getYear($currentDateTime);

    //$mois=getMonth($currentDateTime);

    //$jour=getDay($currentDateTime) ;

    // $hourString = $currentDateTime->format('H');

    //$minuteString = $currentDateTime->format('i');



    //Genere le numero de l'alerte

    $numero_alerte = $id;







    $codealerte = $numero_alerte; //$_POST['codealerte'];

    $dateevenement = date('Y-m-d', strtotime($_POST['dateevenement']));

    $daterapportage = date('Y-m-d', strtotime($_POST['daterapportage'])); //$_POST['daterapportage'];

    $lanceuralerte = $_POST['lanceur'];

    $typeevement = $_POST['typeevement'];

    $typeevement_autre = $_POST['typeevement_autre'];

    $descriptionfaits = $_POST['descriptionfaits'];

    $recommandations = $_POST['recommandations'];

    $evenementsimilaire = $_POST['evenementsimilaire'];

    $dateevenementsimilaire = date('Y-m-d', strtotime($_POST['dateevenementsimilaire'])); //$_POST['dateevenementsimilaire'];

    $occupantzone = $_POST['occupant'];

    $positinfrdcproche = $_POST['positinfrdcproche'];

    $sourceinfo = $_POST['sourceinfo'];

    $detailsourceinfo = $_POST['detailsourceinfo'];

    $telephoneverification = $_POST['telephoneverification'];

    $pcodeprovince = $_POST['pcodeprovince'];

    $pcodeterritoire = $_POST['pcodeterritoire'];

    $pcodechefferie = $_POST['pcodechefferie'];

    $pcodegroupement = $_POST['pcodegroupement'];

    $pcodezonesante = $_POST['pcodezonesante'];

    $pcodeairesante = $_POST['pcodeairesante'];

    $village = $_POST['village'];

    $axealerte = $_POST['axealerte'];

    $hasmouvementpopulation = $_POST['mouvement_population'];

    $village_provenance = $_POST['village_provenance'];

    $village_accueil = $_POST['village_accueil'];

    $nbre_menages = $_POST['nbre_menages'];

    $nbre_personnes = $_POST['nbre_personnes'];

    $nbre_hommes = $_POST['nbre_hommes'];

    $nbre_femmes = $_POST['nbre_femmes'];

    $nbre_filles = $_POST['nbre_filles'];

    $nbre_garcons = $_POST['nbre_garcons'];

    $auteur_presume = $_POST['auteurpresume'];

    $autre_auteur = $_POST['autre_auteur'];

    $autre_victime = $_POST['autre_victime'];

    $is_alerte_validee = "NON"; //$_POST[''];

    $datevalidation = date('Y-m-d', strtotime($_POST['dateevenementsimilaire'])); //$_POST[''];

    $validatedby = ""; //$_POST[''];

    $infocomplementaire = ""; //$_POST[''];

    $type_infocomplementaire = ""; //$_POST[''];

    $impact_alerte = $_POST['impact_alerte'];

    $typemouvement = $_POST['typemouvement'];

    $created_by = $_SESSION['useremail']; //$_POST[''];  // A rendre dynamique

    $data_violations = $_POST['violations'];

    $violations_commises = "";

    $data_victimes = $_POST['victimes'];



    $severite_alerte = $_POST['severite_alerte'];

    $accessibilite_zone = $_POST['accessibilite_zone'];

    $raison_inaccessibilite = $_POST['raison_inaccessibilite'];









    $victimes = "";
    $impacts = "";



    $commentaires = $_POST['commentaires'];

    $autre_impact = $_POST['autre_impact'];



    $latitude = ""; //$_POST['latitude'];

    $longitude = ""; //$_POST['longitude'];



    foreach ($data_violations as $violation) {

        $violations_commises = $violation . "/" . $violations_commises;
    }



    foreach ($data_victimes as $victime) {

        $victimes = $victime . "/" . $victimes;
    }



    foreach ($impact_alerte as $impact) {

        $impacts = $impact . "/" . $impacts;
    }



    echo $violations_commises;

    echo "<hr>";

    echo $victimes;

    echo "<hr>";

    echo $evenementsimilaire;



    //date_default_timezone_set('Africa/Nairobi');

    //$_SESSION['err_descript']

    $errors = 0;



    if (empty($descriptionfaits)) {

        $_SESSION['errors'] = "Ce champ est obligatoire";

        $errors = 1;
    }



    if (empty($village)) {

        $_SESSION['errors'] = "Ce champ est obligatoire";

        $errors = 1;
    }



    if (empty($typeevement_autre) && $typeevement == "Autre") {

        $_SESSION['errors'] = "Ce champ est obligatoire";

        $errors = 1;
    }



    if ($errors == 0) {

        if (isset($_SESSION['useremail'])) {

            try {

                //Connexion a la base de donnees

                //$conn = new PDO("mysql:host=$servername;dbname=myalertbookdb", $username, $password);



                $conn = getconnexion(); //Cette methode est definie dans Db.php

                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);





                //Preparer la requete-insert

                $statment = $conn->prepare(

                    "INSERT INTO  alerte

               

                (

                codealerte,

                dateevenement,

                daterapportage,

                lanceuralerte,

                typeevement,

                typeevement_autre,

                descriptionfaits,

                recommandations,

                evenementsimilaire,

                dateevenementsimilaire,

                occupantzone,

                positinfrdcproche,

                sourceinfo,

                detailsourceinfo,

                telephoneverification,

                pcodeprovince,

                pcodeterritoire,

                pcodechefferie,

                pcodegroupement,

                pcodezonesante,

                pcodeairesante,

                village,

                axealerte,

                hasmouvementpopulation,

                village_provenance,

                village_accueil,

                nbre_menages,

                nbre_personnes,

                nbre_hommes,

                nbre_femmes,

                nbre_filles,

                nbre_garcons,

                auteurpresume,             

                autre_auteur,            

                autre_victime,

                is_alerte_validee,

                datevalidation,

                validatedby,

                infocomplementaire,

                type_infocomplementaire,

                impact_alerte,

                typemouvement,

                created_by,

                violations_commises,

                victimes,

                commentaires,

                autre_impact,

                latitude,

                longitude,

                severite_alerte,

                accessibilite_zone,

                raison_inaccessibilite

   

                )

                VALUES

                (

                   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?,

   ?

   

   

                )"

                );



                //Execution de la requete

                $statment->execute([

                    $codealerte,

                    $dateevenement,

                    $daterapportage,

                    $lanceuralerte,

                    $typeevement,

                    $typeevement_autre,

                    $descriptionfaits,

                    $recommandations,

                    $evenementsimilaire,

                    $dateevenementsimilaire,

                    $occupantzone,

                    $positinfrdcproche,

                    $sourceinfo,

                    $detailsourceinfo,

                    $telephoneverification,

                    $pcodeprovince,

                    $pcodeterritoire,

                    $pcodechefferie,

                    $pcodegroupement,

                    $pcodezonesante,

                    $pcodeairesante,

                    $village,

                    $axealerte,

                    $hasmouvementpopulation,

                    $village_provenance,

                    $village_accueil,

                    $nbre_menages,

                    $nbre_personnes,

                    $nbre_hommes,

                    $nbre_femmes,

                    $nbre_filles,

                    $nbre_garcons,

                    $auteur_presume,

                    $autre_auteur,

                    $autre_victime,

                    $is_alerte_validee,

                    $datevalidation,

                    $validatedby,

                    $infocomplementaire,

                    $type_infocomplementaire,

                    $impacts,

                    $typemouvement,

                    $created_by,

                    $violations_commises,

                    $victimes,

                    $commentaires,

                    $autre_impact,

                    $latitude,

                    $longitude,



                    $severite_alerte,

                    $accessibilite_zone,

                    $raison_inaccessibilite

                ]);





                //----------------------Recuperer les superviseur de la province pour envoyer les email-----------------

                $user_role = "SUPERVISEUR";

                $province_code = $_SESSION['provinceuser'];



                $sql = "SELECT * FROM utilisateur WHERE user_role=? AND user_pcodeprovince=?";

                $stmt = $conn->prepare($sql);

                $stmt->execute([$user_role, $province_code]);



                $superviseurs = $stmt->fetchAll();





                //----------------------------------------------Envoi Email-------------------------------





                foreach ($superviseurs as $sup) {



                    $mail->setFrom('alertbookclusterprotection@gmail.com');

                    $mail->addAddress($sup['useremail']);

                    $mail->Subject = "Nouvelle alerte....!!!";

                    $mail->Body = <<<END

               

               $lanceuralerte Signale un Evenement concernant $typeevement  dans le village de $village. Connectez-vous a AlertBook(www.alertbook.org) pour les details;               

               END;



                    try {

                        $mail->send();
                    } catch (Exception $e) {

                        echo "Le message n'a pas pu être envoyé: " . $e->getMessage();
                    }
                }

                //-----------------------------------------------Fin Envoi Email-----------------------------------------------------







                unset($_SESSION['errors']);

                $_SESSION['success_message'] = "Alerte enregistrée avec succès";

                //header('location:form_listalertes.php');

                $_SESSION['code_alerte'] = $codealerte;

                header('location:form_addviolations.php?code_alerte=' . $codealerte);



                //$codealerte



            } catch (PDOException $e) {



                $_SESSION['error_message'] = "Une erreur est survenu avant la sauvegarde";

                header('location:form_error.php');





                return $e->getMessage();
            }
        } else {



            $_SESSION['error_message'] = "Veuillez vous connecter avant de continuer";

            header('location:form_login.php');
        }
    } else {

        header('location:form_newalerte.php');
    }
} else {

    echo "IS NOT SET";
}



function isLoggedIn()

{

    if (isset($_SESSION['useremail'])) {

        return true;
    } else {

        return false;
    }
}

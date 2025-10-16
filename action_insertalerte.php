<?php

require_once('Db.php');
require_once('mailer.php');
require_once('controller.php');

//is_superviseur();
isMoniteurOrSuperviseur();

// Initialisation des erreurs

function GenerateCodeAlerte()
{
    $id = hexdec(uniqid()); // returns a 13 digit number

    $id = substr($id, -8);

    return $id;
}

//Recuperation des variables du formulaire
$codealerte = GenerateCodeAlerte();

$lanceur = $_POST['lanceur'] ?? null;
$sourceinfo = $_POST['sourceinfo'] ?? null;
$detailsourceinfo = $_POST['detailsourceinfo'] ?? null;
$typeevement = $_POST['typeevement'] ?? null;
$severite_alerte = $_POST['severite_alerte'] ?? null;
$evenementsimilaire = $_POST['evenementsimilaire'] ?? null;

$descriptionfaits = $_POST['descriptionfaits'] ?? null;
$occupant = $_POST['occupant'] ?? null;
$positinfrdcproche = $_POST['positinfrdcproche'] ?? null;
$accessibilite_zone = $_POST['accessibilite_zone'] ?? null;
$raison_inaccessibilite = $_POST['raison_inaccessibilite'] ?? null;
$pcodeprovince = $_POST['pcodeprovince'] ?? null;
$pcodeterritoire = $_POST['pcodeterritoire'] ?? null;
$pcodechefferie = $_POST['pcodechefferie'] ?? null;
$pcodegroupement = $_POST['pcodegroupement'] ?? null;
$pcodezonesante = $_POST['pcodezonesante'] ?? null;
$pcodeairesante = $_POST['pcodeairesante'] ?? null;
$village = $_POST['village'] ?? null;
$axealerte = $_POST['axealerte'] ?? null;
$autre_victime = $_POST['autre_victime'] ?? null;
$auteurpresume = $_POST['auteurpresume'] ?? null;
$autre_auteur = $_POST['autre_auteur'] ?? null;
$mouvement_population = $_POST['mouvement_population'] ?? null;
$typemouvement = $_POST['typemouvement'] ?? null;
$village_provenance = $_POST['village_provenance'] ?? null;
$village_accueil = $_POST['village_accueil'] ?? null;
$nbre_menages = $_POST['nbre_menages'] ?? null;
$nbre_personnes = $_POST['nbre_personnes'];
$nbre_femmes = $_POST['nbre_femmes'];
$nbre_hommes = $_POST['nbre_hommes'];
$nbre_filles = $_POST['nbre_filles'];
$nbre_garcons = $_POST['nbre_garcons'];
$recommandations = $_POST['recommandations'] ?? null;



//Validation des dates

/*$dateevenement = date('Y-m-d', strtotime($_POST['dateevenement'])); //$_POST['dateevenement'] ?? null;
$daterapportage = date('Y-m-d', strtotime($_POST['daterapportage']));*/




//Traitement des variables tableau (Selections multiple)
$data_violations = $_POST['violations'];
$data_victimes = $_POST['victimes'];
$impact_alerte = $_POST['impact_alerte'];

if (is_array($data_violations)) {
    // Exemple : stocker dans une seule colonne, séparées par des virgules
    $violations_string = implode('/', $data_violations);
}

if (is_array($data_victimes)) {
    // Exemple : stocker dans une seule colonne, séparées par des virgules
    $victimes_string = implode('/', $data_victimes);
}

if (is_array($impact_alerte)) {
    // Exemple : stocker dans une seule colonne, séparées par des virgules
    $impacts_string = implode('/', $impact_alerte);
}





//Autres variables
$is_alerte_validee = "NON";
$datevalidation = date('Y-m-d', strtotime($_POST['dateevenementsimilaire']));
$validatedby = "";
$infocomplementaire = "";
$type_infocomplementaire = "";
$created_by =  $_SESSION['useremail'];
$latitude = "00000";
$longitude = "00000";
$commentaires = "-";
$autre_impact = "-";


$dateevenement = date('Y-m-d', strtotime($_POST['dateevenement']));
$daterapportage = date('Y-m-d', strtotime($_POST['daterapportage']));
$dateevenementsimilaire = date('Y-m-d', strtotime($_POST['dateevenementsimilaire']));



$erreurs = [];
if (empty($village)) {
    $erreurs[] = "Le village/localité est obligatoire.";
}

if (empty($descriptionfaits)) {
    $erreurs[] = "La description des faits est requise.";
}



if ($mouvement_population == 'Oui') {
    if (empty($village_provenance) || empty($village_accueil))
        $erreurs[] = "Les localités d'accueil et de provenance sont obligatoire";
}

/*if (IsFutureDate($date_evenement)) {
    $erreurs[] = "La date de l'évenement ne peut pas être dans le futur";
} else {
    $dateevenement = date('Y-m-d', strtotime($_POST['dateevenement']));
}

if (IsFutureDate($date_rapportage)) {
    $erreurs[] = "La date de l'évenement ne peut pas être dans le futur";
} else {
    $daterapportage = date('Y-m-d', strtotime($_POST['daterapportage']));
}*/








/*if (count($erreurs) > 0) {
    // Afficher les erreurs
    foreach ($erreurs as $err) {
        echo "<p style='color:red;'>$err</p>";
    }
    exit;
}*/


//Connection a la base de donnees et insertion des donnees
$conn = getconnexion(); //Cette methode est definie dans Db.php
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



$sql = "INSERT INTO alerte (
codealerte,
dateevenement,
daterapportage,
lanceuralerte,
typeevement,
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
auteurpresume,
victimes,
mois_alerte,
updated_by,
update_date,
commentaires,
coordonnees_gps,
autre_impact,
longitude,
latitude,
typeevement_autre,
severite_alerte,
accessibilite_zone,
raison_inaccessibilite

) VALUES 
(?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?,	?)";

$statment = $conn->prepare($sql);
$ok = $success = $statment->execute([
    $codealerte,
    $dateevenement,
    $daterapportage,
    $lanceur,
    $typeevement,
    $descriptionfaits,
    $recommandations,
    $evenementsimilaire,
    $dateevenementsimilaire,
    $occupant,
    $positinfrdcproche,
    $sourceinfo,
    $detailsourceinfo,
    "NA",
    $pcodeprovince,
    $pcodeterritoire,
    $pcodechefferie,
    $pcodegroupement,
    $pcodezonesante,
    $pcodeairesante,
    $village,
    $axealerte,
    $mouvement_population,
    $village_provenance,
    $village_accueil,
    $nbre_menages,
    $nbre_personnes,
    $nbre_hommes,
    $nbre_femmes,
    $nbre_filles,
    $nbre_garcons,
    $autre_auteur,
    $autre_victime,
    $is_alerte_validee,
    null,
    "NA",
    "NA",
    "NA",
    $impacts_string,
    $typemouvement,
    $created_by,
    $violations_string,
    $auteurpresume,
    $victimes_string,
    "NA",
    "A preciser",
    "A preciser",
    "A preciser",
    "A preciser",
    "A preciser",
    "A preciser",
    "A preciser",
    "A preciser",
    $severite_alerte,
    $accessibilite_zone,
    $raison_inaccessibilite

]);


if (!$ok) {
    // En cas d’échec silencieux (rare si ERRMODE_EXCEPTION), renvoyer l’info PDO
    $err = $stmt->errorInfo();
    echo json_encode([
        'status' => 'error',
        'message' => 'Échec d’exécution SQL',
        'pdo' => $err
    ]);
    exit;
}

$insertedId = $conn->lastInsertId();
try {
    // ... ta boucle d’envoi email aux superviseurs, etc.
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
               $lanceur Signale un Evenement concernant $typeevement  dans le village de $village. Connectez-vous a AlertBook(www.alertbook.org) pour les details;               
               END;
        try {
            $mail->send();
        } catch (Exception $e) {
            echo "Le message n'a pas pu être envoyé: " . $e->getMessage();
        }
    }

    //-----------------------------------------------Fin Envoi Email-----------------------------------------------------
} catch (Throwable $mailEx) {
    // On n’échoue pas l’insertion pour un souci email
}

echo json_encode([
    'status' => 'success',
    'message' => 'Alerte enregistrée.',
    'id' => $insertedId,
    'rows' => $stmt->rowCount()
]);










//////////////////////////////////////////////////////NOUVEAU CODE ICI//////////////////////////////////////////////////

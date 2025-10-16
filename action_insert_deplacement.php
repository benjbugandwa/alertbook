<?php

require_once('Db.php');
//is_superviseur();
session_start();
$conn = getconnexion(); //Cette methode est definie dans Db.php

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupération des données


$date_deplacement = date('Y-m-d', strtotime($_POST['dateevenement'])); // $_POST['dateevenement'] ?: null;
$code_alerte = $_POST['code_alerte'] ?: null;
$type_mouvement = $_POST['type_mouv'];
$province_prov = $_POST['pcodeprovince_prov'];
$territoire_prov = $_POST['pcodeterritoire_prov'];
$zonesante_prov = $_POST['pcodezonesante_prov'];
$localite_prov = $_POST['localite_prov'];

$province_accl = $_POST['pcodeprovince_accl'];
$territoire_accl = $_POST['pcodeterritoire_accl'];
$zonesante_accl = $_POST['pcodezonesante_accl'];
$localite_accl = $_POST['localite_accl'];

$total_menages = $_POST['nbre_menages'];
$total_individus = $_POST['nbre_indiv'];


$total_hommes = 0;
$total_femmes = 0;
$total_filles = 0;
$total_garcons = 0;
$site_spontane = '-';
$type_logement = $_POST['typelogement'];
$recommandations = $_POST['comments'];
$created_by = $_SESSION['useremail'];



// Insertion SQL
$sql = "INSERT INTO deplacements
    (
date_deplacement, 
code_alerte, 
type_mouvement, 
province_prov, 
territoire_prov, 
zonesante_prov, 
localite_prov, 
province_accl, 
territoire_accl, 
zonesante_accl,
localite_accl,
total_menages, 
total_individus, 
total_hommes, 
total_femmes, 
total_filles, 
total_garcons, 
site_spontane, 
type_logement, 
recommandations, 
created_by)  
VALUES (?, ?, ?, ?, ?,?, ?, ?, ?, ?,?, ?, ?, ?, ?,?, ?, ?, ?, ?,?)";


$stmt = $conn->prepare($sql);

$success = $stmt->execute([
    $date_deplacement,
    $code_alerte,
    $type_mouvement,
    $province_prov,
    $territoire_prov,
    $zonesante_prov,
    $localite_prov,
    $province_accl,
    $territoire_accl,
    $zonesante_accl,
    $localite_accl,
    $total_menages,
    $total_individus,
    $total_hommes,
    $total_femmes,
    $total_filles,
    $total_garcons,
    $site_spontane,
    $type_logement,
    $recommandations,
    $created_by
]);

if ($success) {
    echo 'success';
} else {
    echo 'error';
}

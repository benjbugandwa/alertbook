<?php
session_start();
require_once('Db.php');

$conn = getconnexion(); //Cette methode est definie dans Db.php
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$idalerte = $_POST['idalerte'] ?? null;

if (isset($_POST['idalerte'])) {

    $id = (int) $_POST['idalerte'];

    $statment = $conn->prepare(
        "SELECT * FROM  alerte AS a
             LEFT JOIN province AS p ON a.pcodeprovince=p.pcodeprovince
             LEFT JOIN territoire AS t ON a.pcodeterritoire=t.pcodeterritoire
             LEFT JOIN chefferie AS c ON  a.pcodechefferie=c.pcodechefferie
             LEFT JOIN zonesante AS z ON a.pcodezonesante=z.pcodezonesante
             LEFT JOIN airesante AS r ON a.pcodeairesante=r.pcodeairesante             
             WHERE idalerte=?
             "
    );

    $statment->execute([$id]);
    $alerte = $statment->fetch();

    if ($alerte != NULL) {

        echo json_encode($alerte);
    } else {
        echo 'Oups...............';
    }
}

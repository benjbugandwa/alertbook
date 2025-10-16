<?php

require_once('Db.php');
is_superviseur();
$conn = getconnexion(); //Cette methode est definie dans Db.php

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupération des données
$categorie = $_POST['type_doc'];
$titre = $_POST['titre_doc'];
$date = date('Y-m-d', strtotime($_POST['dateevenement'])); // $_POST['dateevenement'] ?: null;
$auteur = $_POST['auteur_doc'] ?: null;

// Gérer l'upload
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir);

$fileName = basename($_FILES["file_doc"]["name"]);
$targetFile = $uploadDir . time() . "_" . $fileName;

if (move_uploaded_file($_FILES["file_doc"]["tmp_name"], $targetFile)) {
    // Insertion SQL
    $stmt = $conn->prepare("INSERT INTO documents (categorie_doc, titre_doc, datepublication_doc, Auteur_doc, file_doc)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$categorie, $titre, $date, $auteur, $targetFile]);

    http_response_code(200);
    echo "OK";
} else {
    http_response_code(500);
    echo "Échec de l'upload.";
}

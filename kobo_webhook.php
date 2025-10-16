<?php

require_once('Db.php');
//is_superviseur();

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    http_response_code(400);
    echo "Invalid JSON data";
    exit;
}

try {
    $conn = getconnexion(); //Cette methode est definie dans Db.php

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Extraire les valeurs des champs de ton formulaire Kobo
    // $code_alerte = $data['Code_alerte'] ?? null;
    $date_alerte = $data['Date_de_signalement'] ?? null;
    $type_evenement = $data['Type_d_evenement'] ?? null;
    $description_faits = $data['Description_des_faits'] ?? null;
    $uuid = $data['_uuid'] ?? null;
    $kobo_id = $data['_id'] ?? null;



    $stmt = $conn->prepare("INSERT INTO AlertTestMobile (date_alerte,Type_evenement,description_faits,kobo_UUID,kobo_id)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$date_alerte, $type_evenement, $description_faits, $uuid, $kobo_id]);
    http_response_code(200);
    echo "Data saved successfully";
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database error: " . $e->getMessage();
}

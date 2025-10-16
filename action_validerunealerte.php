<?php
session_start();
require_once('Db.php');
is_superviseur();

$conn = getconnexion(); //Cette methode est definie dans Db.php
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$idalerte = $_POST['idalerte'] ?? null;

$is_alerte_validee = 'Oui';
$currentDate = date("Y-m-d");
$validation_date =  date("Y-m-d", strtotime($currentDate));
$validated_by = $_SESSION['useremail'];

$user_role = $_SESSION['user_role'];

$sql = "UPDATE  alerte
SET
 
 is_alerte_validee=:is_alerte_validee,
 datevalidation=:datevalidation,
 validatedby=:validatedby,
 updated_by=:updated_by,
 update_date=:update_date
 

 WHERE idalerte =:id
 ";

$statement = $conn->prepare($sql);


$statement->bindParam(':is_alerte_validee', $is_alerte_validee);
$statement->bindParam(':datevalidation', $validation_date);
$statement->bindParam(':validatedby', $validated_by);
$statement->bindParam(':updated_by', $validated_by);
$statement->bindParam(':update_date', $validation_date);
$statement->bindParam(':id', $idalerte);

if ($idalerte) {
    if ($user_role != "MONITEUR") {
        if ($statement->execute()) {
            echo 'success';
        } else {
            echo 'error';
        }
    } else {
    }
}

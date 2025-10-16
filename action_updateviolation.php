<?php 
session_start();
require_once('Db.php');
if(isset($_POST['updateviolation']) )
{
    
    $currentDateTime = new DateTime('now');
    $line_id=$_SESSION['line_id'];
  

    function gererateRandom()
    {
        $result=mt_rand(100000,999999);
        return strval($result);
    }

     function getYear($pdate) {
        $date = DateTime::createFromFormat("Y-m-d", $pdate);
        return $date->format("Y");
    }

     function getMonth($pdate) {
        $date = DateTime::createFromFormat("Y-m-d", $pdate);
        return $date->format("m");
    }

     function getDay($pdate) {
        $date = DateTime::createFromFormat("Y-m-d", $pdate);
        return $date->format("d");
    }

    $user_role=$_SESSION['user_role'];

    $codealerte=$_POST['codealerte'];
    $codeviolation=$_POST['codeviolation'];
    
    $filles0a4ans=$_POST['filles0a4ans'];
    $filles5a11ans=$_POST['filles5a11ans'];
    $filles12a17ans=$_POST['filles12a17ans'];
    $femmes18a59ans=$_POST['femmes18a59ans'];
    $femmes60plus=$_POST['femmes60plus']; 
    
    $garcons0a4ans=$_POST['garcons0a4ans'];
    $garcons5a11ans=$_POST['garcons5a11ans'];
    $garcons12a17ans=$_POST['filles12a17ans'];
    $hommes18a59ans=$_POST['hommes18a59ans'];
    $hommes60plus=$_POST['hommes60plus']; 

    $commentaires_violation=$_POST['commentaires']; 

    $nbre_victimes=$filles0a4ans+$garcons5a11ans+$filles12a17ans+$femmes18a59ans+$femmes60plus;
    $nbre_victimes=$nbre_victimes+$garcons0a4ans+ $garcons5a11ans+$garcons12a17ans+$hommes18a59ans+$hommes60plus;
    
    
 

    $updated_by=$_SESSION['useremail'];
 

   $currentDate = date("Y-m-d");
   $currentTime = date("H:i:s");
   $validation_date =  date("Y-m-d H:i:s", strtotime($currentDate . $currentTime));
   

    try
    {
       
        
        $conn = getconnexion(); //Cette methode est definie dans Db.php
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        

        //Preparer la requete-insert
$sql="UPDATE  violationalerte
SET
 
nbre_victimes=:nbre_victimes,
commentaires_violation=:commentaires_violation,

 
filles0a4ans=:filles0a4ans,
filles5a11ans=:filles5a11ans,
filles12a17ans=:filles12a17ans,
femmes18a59ans=:femmes18a59ans,
femmes60plus=:femmes60plus,

garcons0a4ans=:garcons0a4ans,
garcons5a11ans=:garcons5a11ans,
garcons12a17ans=:garcons12a17ans,
hommes18a59ans=:hommes18a59ans,
hommes60plus=:hommes60plus


 WHERE line_id =:line_id 
 ";

$statement = $conn->prepare($sql);

$statement->bindParam(':nbre_victimes', $nbre_victimes);
$statement->bindParam(':commentaires_violation', $commentaires_violation);

$statement->bindParam(':filles0a4ans', $filles0a4ans);
$statement->bindParam(':filles5a11ans', $filles5a11ans);
$statement->bindParam(':filles12a17ans', $filles12a17ans);
$statement->bindParam(':femmes18a59ans', $femmes18a59ans);
$statement->bindParam(':femmes60plus', $femmes60plus);

$statement->bindParam(':garcons0a4ans', $garcons0a4ans);
$statement->bindParam(':garcons5a11ans', $garcons5a11ans);
$statement->bindParam(':garcons12a17ans', $garcons12a17ans);
$statement->bindParam(':hommes18a59ans', $hommes18a59ans);
$statement->bindParam(':hommes60plus', $hommes60plus);


//$statement->bindParam(':codealerte', $codealerte);
$statement->bindParam(':line_id', $line_id);

        //Execution de la requete

        if($user_role!="MONITEUR")
        {
            if($statement->execute()) 
            {
                 // echo "<script>alert('Donnees enregistrées avec succès');document.location='index.php'</script>";
                 $_SESSION['success_message']="Alerte mise à jour avec succès";
                 header('location:form_listalertes.php?start=0');
                 echo $codealerte;
                 echo $codeviolation;
            }
            else{
                 $_SESSION['error_message']="Une erreur est survenu pendant la mise à jour";
                 header('location:form_detailalerte.php');
     
            }
        }
        else
        {
            $_SESSION['error_message']="Vous n etes pas autorisé à effectuer cette action: ";
            header('location:form_login.php');

        }
      
   
       
      
    }
    catch(Exception $e){

        $_SESSION['error_message']="Une erreur est survenue: ".$e->getMessage();
        header('location:form_error.php');

        return $e->getMessage();
    }

    
   
}
else
{
    $_SESSION['error_message']="Veuillez vous connectez pour effectuer cette action: ";
    header('location:form_login.php');
}

?>
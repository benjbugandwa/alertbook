<?php 
session_start();
require_once('Db.php');




     $codealerte=$_POST['codealerte'];
  
     $nbre_victimes=$_POST['nbre_victimes'];
     $commentaires=$_POST['commentaires'];
     $codeviolation=$_POST['codeviolation'];




     $filles0a4ans=$_POST['filles0a4ans'];
     $filles5a11ans=$_POST['filles5a11ans'];
     $filles12a17ans=$_POST['filles12a17ans'];
     $femmes18a59ans=$_POST['femmes18a59ans'];
     $femmes60plus=$_POST['femmes60plus'];

     $garcons0a4ans=$_POST['garcons0a4ans'];
     $garcons5a11ans=$_POST['garcons5a11ans'];
     $garcons12a17ans=$_POST['garcons12a17ans'];
     $hommes18a59ans=$_POST['hommes18a59ans'];
     $hommes60plus=$_POST['hommes60plus'];

     //Calcul du nombre total des victimes
     $nbre_victimes=($filles0a4ans+$filles5a11ans+$filles12a17ans+$femmes18a59ans+$femmes60plus);
     $nbre_victimes=$nbre_victimes+($garcons0a4ans+$garcons5a11ans+$garcons12a17ans+$hommes18a59ans+$hommes60plus);
    
     
      echo $codealerte;
      echo $codeviolation;
      echo $nbre_victimes;
      echo $commentaires;
     //get current date
    // $date = date('Y-m-d H:i:s');
    // $createdate=date('Y-m-d',strtotime(date('Y-m-d H:i:s')));

    //$_SESSION['code_alerte']=$codealerte;
     try
     {
         $conn = getconnexion(); //Cette methode est definie dans Db.php
         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
         $statment=$conn->prepare
         (
             "INSERT INTO violationalerte
             (
                code_alerte,
                nbre_victimes,
                commentaires_violation,
                code_violation,

                filles0a4ans,
                filles5a11ans,
                filles12a17ans,
                femmes18a59ans,
                femmes60plus,
                garcons0a4ans,
                garcons5a11ans,
                garcons12a17ans,
                hommes18a59ans,
                hommes60plus
                
                )
              VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
         );
 
         //Execution de la requete

         
         $statment->execute
         ([


            $codealerte,         
            $nbre_victimes,
            $commentaires,
            $codeviolation,

            $filles0a4ans,
            $filles5a11ans,
            $filles12a17ans,
            $femmes18a59ans,
            $femmes60plus,

            $garcons0a4ans,
            $garcons5a11ans,
            $garcons12a17ans,
            $hommes18a59ans,
            $hommes60plus
                        
         ]);
        
        
        //echo "Data added successfully";
         echo json_encode(array("statusCode"=>200));
         //$_SESSION['success_message']="Violation enregistrée avec succès";
         //header('location:form_addviolations.php');
         
     }
     catch(Exception $e){
        $_SESSION['error_message']="Une erreur est survenue: ".$e->getMessage();
        header('location:form_error.php');
         return $e->getMessage();
     }
 
    


?>
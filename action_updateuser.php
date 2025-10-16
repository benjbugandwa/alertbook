<?php 
session_start();
require_once('Db.php');
require_once('mailer.php');

if(isset($_POST['updateuser']) )
{
        
    $profile=$_POST['userrole'];
    $isActive=$_POST['isactive'];  
    $email=$_POST['email'];  
    $user_role=$_SESSION['user_role'];
    

    try
    {
        //Connexion a la base de donnees
        //$conn = new PDO("mysql:host=$servername;dbname=myalertbookdb", $username, $password);
        
        $conn = getconnexion(); //Cette methode est definie dans Db.php
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        

        //Preparer la requete-insert
$sql="UPDATE  utilisateur
SET
 
 
 user_role=:profile,
 user_isactive=:isactive
 
 

 WHERE useremail =:email
 ";

$statement = $conn->prepare($sql);

$statement->bindParam(':profile', $profile);
$statement->bindParam(':isactive', $isActive);
$statement->bindParam(':email', $email);


        //Execution de la requete

        if($user_role=="ADMINISTRATEUR")
        {
            if($statement->execute()) 
            {
                 // echo "<script>alert('Donnees enregistrées avec succès');document.location='index.php'</script>";
                 $_SESSION['success_message']="Ce compte a été activé avec succès";
                 header('location:form_listusers.php');
                 if($isActive=="Oui")
                 {
                    
                                        
                    
//----------------------------------------------Envoi Email-------------------------------
        

               $mail->setFrom('alertbookclusterprotection@gmail.com');
               $mail->addAddress($email);
               $mail->Subject="Votre compte AlertBook a été activé";                              
               $mail->Body=<<<END
               
               Votre compte AlertBook(www.alertbook.org) a ete activé. Vous pouvez vous connecter ici: (www.alertbook.org)        
               END;

               try{
                        $mail->send();

               }
               catch(Exception $e)
                {
                    echo "Le message n'a pas pu être envoyé: ".$e->getMessage();
                }
   
           
   //-----------------------------------------------Fin Envoi Email-------------------------------
                 }
            }
            else{
                 $_SESSION['error_message']="Une erreur est survenu pendant la mise à jour";
                 header('location:form_detailuser.php');
     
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
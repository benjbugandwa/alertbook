<?php

//use function Safe\password_hash;

session_start();
require_once('Db.php');


if(isset($_POST['register']))
{
     //Collecter les données du formulaire
     $email=$_POST['email'];
     $password=$_POST['password'];
     $passwordconf=$_POST['confirmpassword'];
     $organisation=strtoupper($_POST['organisation']);
     $fullname=$_POST['fullname'];     
     $userrole="MONITEUR";     
     $telephone=$_POST['phonenumber'];
     $isactive="Non";
     $province=$_POST['province'];
     $passwordchanged="Non";
     $passwordchangeddate=null;
     $createdby="Production";


     $enc_password=password_hash($password,PASSWORD_DEFAULT);
     //get current date
    // $date = date('Y-m-d H:i:s');
    // $createdate=date('Y-m-d',strtotime(date('Y-m-d H:i:s')));

    //Verifier le format de l'adresse email
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $_SESSION['error_message']="Adresse email invalide";
        header('location:form_register.php');
    }

    


     try
     {
         $conn = getconnexion(); //Cette methode est definie dans Db.php
         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
         
         
         //Verifier si adresse email existe deja
        $query=$conn->prepare("SELECT * FROM utilisateur WHERE useremail=?");
        $query->execute([$email]);
        $result=$query->rowCount();

        if($result>0)
        {
            $_SESSION['error_message']="Un utilisateur avec cette adresse email existe déjà";
            header('location:form_register.php');
        }
        else
        {
            $statment=$conn->prepare
            (
                "INSERT INTO utilisateur
                (
                   useremail,
                   user_password,
                   sigle_organisation,
                   fullname,
                   user_role,
                   user_phonenumber,
                   user_isactive,
                   user_pcodeprovince,
                   user_passwordchanged,
                   passwordchanged_date,
                   user_createdby
                   
                   )
                 VALUES(?,?,?,?,?,?,?,?,?,?,?)"
            );
    
            //Execution de la requete
   
            
            $statment->execute
            ([
   
   
               $email,
               $password,
               $organisation,
               $fullname,    
               $userrole,    
               $telephone,
               $isactive,
               $province,
               $passwordchanged,
               $passwordchangeddate,
               $createdby
               
            ]);
   
   
   
            //echo "<script>alert('Donnees enregistrées avec succès');document.location='index.php'</script>";
           $_SESSION['success_message']="Votre compte a été enregistré avec succès. Contacter les administrateurs pour son activation";
           header('location:index.php');

        }
         
     }
     catch(Exception $e){
        $_SESSION['error_message']="Une erreur est survenue: ".$e->getMessage();
        header('location:form_error.php');
         return $e->getMessage();
     }
 
    
}

?>
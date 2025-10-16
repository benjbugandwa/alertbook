<?php

session_start();

function getconnexion()
{
    $database = '';
    $servername = 'localhost';
    $username = 'root';
    $password = '';

    /* $servername = 'alertbidbuser.mysql.db';
    $username = 'alertbidbuser';
    $password = 'Alert2023User';*/




    try {
        $database = new PDO("mysql:host=$servername;dbname=alertbidbuser", $username, $password);
        $database->exec("SET NAMES 'utf8';");
        return $database;
    } catch (PDOException $e) {
        throw new exception($e->getMessage());
    }
}

function redirect($message, $page)
{
    $_SESSION['message'] = $message;
    header("Location: $page");
    exit(0);
}

function is_loggedin()
{
    if (!isset($_SESSION['useremail'])) {
        $_SESSION['error_message'] = [
            'type' => 'danger',
            'text' => 'Vous devez vous connecter pour accéder à cette page.'
        ];
        header('location:form_login.php');
        exit();
    }
}

function is_superviseur()
{
    if (!isset($_SESSION['useremail'])) {
        $_SESSION['error_message'] = [
            'type' => 'danger',
            'text' => 'Vous devez vous connecter pour accéder à cette page.'
        ];
        header('location:form_login.php');
        exit();
    } else if ($_SESSION['user_role'] != "SUPERVISEUR") {
        $_SESSION['error_message'] = [
            'type' => 'danger',
            'text' => 'Votre profil ne vous permet pas d\'effectuer cette action'
        ];
        header('location:form_login.php');
        exit();
    }
}

function isMoniteurOrSuperviseur()
{
    if (!isset($_SESSION['useremail'])) {
        $_SESSION['error_message'] = [
            'type' => 'danger',
            'text' => 'Vous devez vous connecter pour accéder à cette page.'
        ];
        header('location:form_login.php');
        exit();
    } else if ($_SESSION['user_role'] == "SUPERVISEUR" || $_SESSION['user_role'] == 'MONITEUR') {
    } else {

        $_SESSION['error_message'] = [
            'type' => 'danger',
            'text' => 'Votre profil ne vous permet pas d\'effectuer cette action'
        ];
        header('location:form_login.php');
        exit();
    }
}

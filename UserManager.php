<?php
require_once('Db.php');
class UserManager
{

    private $pdo;
    // --- Constructeur pour initialiser la connexion ---
    public function __construct($host, $dbname, $username, $password)
    {
        try {
            $this->pdo = getconnexion(); //Cette methode est definie dans Db.php
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    public function getAllUsers()
    {
        $stmt = $this->pdo->query("SELECT * FROM User ORDER BY create_date DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- 2. Insérer un nouvel utilisateur ---
    public function addUser($useremail, $user_password, $sigle_organisation, $fullname, $user_role, $user_phonenumber, $user_isactive, $user_pcodeprovince, $user_passwordchanged, $user_createdby)
    {
        $sql = "INSERT INTO utilisateur (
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
                user_createdby) 
                VALUES (:useremail, :user_password, :sigle_organisation, :fullname, :user_role, :user_phonenumber, :user_isactive,:user_pcodeprovince,:user_passwordchanged NOW(), :user_createdby)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':useremail' => $useremail,
            ':user_password' => $user_password,
            ':sigle_organisation' => $sigle_organisation,
            ':fullname' => $fullname,
            ':user_role' => $user_role,
            ':user_phonenumber' => $user_phonenumber,
            ':user_isactive' => $user_isactive,
            ':user_pcodeprovince' => $user_pcodeprovince,
            ':user_passwordchanged' => $user_passwordchanged,
            ':user_createdby' => $user_createdby
        ]);
    }

    public function updateUser($useremail, $sigle_organisation, $fullname, $user_role, $user_phonenumber, $user_isactive, $user_pcodeprovince) {}

    // --- 5. Rechercher un utilisateur par nom et organisation ---
    public function searchUser($fullname,  $sigle_organisation)
    {
        $sql = "SELECT * FROM  utilisateur
                WHERE fullname LIKE :fullname 
                OR sigle_organisation LIKE :sigle_organisation";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':fullname' => "%$fullname%",
            ':sigle_organisation' => "% $sigle_organisation%"
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

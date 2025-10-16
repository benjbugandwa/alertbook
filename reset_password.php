<?php

require_once('Db.php');

$token = $_GET["token"];



$token_hash = hash("sha256", $token);



$conn = getconnexion(); //Cette methode est definie dans Db.php

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);





//Preparer la requete-insert

$statment = $conn->prepare(

  "SELECT * FROM utilisateur WHERE  reset_token_hash=?"







);



//Execution de la requete

$result = $statment->execute([$token_hash]);



$user = $statment->fetch();



if ($user === null) {

  die("le jeton de securité n'est pas valide");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {

  die("le jeton de securité a expiré");
}



?>







<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Changer mot de passe</title>



  <!-- Google Font: Source Sans Pro -->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->

  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

  <!-- icheck bootstrap -->

  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">

  <!-- Theme style -->

  <link rel="stylesheet" href="dist/css/adminlte.min.css">

</head>

<body class="hold-transition login-page">

  <div class="login-box">

    <div class="login-logo">

      <a href="../../index2.html"><b>AlertBook</b></a>

    </div>

    <!-- /.login-logo -->





    <span>









    </span>









    <div class="card">

      <div class="card-body login-card-body">

        <p class="login-box-msg">Vous pouvez choisir un nouveau mot de passe</p>




        <form action="action_reset_password.php" method="post">

          <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

          <div class="input-group mb-3">

            <input type="password" name="password" id="password" class="form-control" placeholder="Nouveau mot de passe">

            <div class="input-group-append">

              <div class="input-group-text">

                <span class="fas fa-lock"></span>

              </div>

            </div>

          </div>





          <div class="input-group mb-3">

            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirmer le mot de passe">

            <div class="input-group-append">

              <div class="input-group-text">

                <span class="fas fa-lock"></span>

              </div>

            </div>

          </div>

          <div class="row">

            <div class="col-8">

              <div class="icheck-primary">

                <!--<input type="checkbox" id="remember">

              <label for="remember">

                Remember Me

              </label>-->

              </div>

            </div>

            <!-- /.col -->

            <div class="social-auth-links text-center mb-3">

              <button type="submit" name="resetbtn" class="btn btn-block btn-primary">changer mot passe</button>

            </div>

            <!-- /.col -->

          </div>

        </form>



        <div class="social-auth-links text-center mb-3">



        </div>

        <!-- /.social-auth-links -->





        <p class="mb-0">



        </p>

      </div>

      <!-- /.login-card-body -->

    </div>

  </div>

  <!-- /.login-box -->



  <!-- jQuery -->

  <script src="plugins/jquery/jquery.min.js"></script>

  <!-- Bootstrap 4 -->

  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- AdminLTE App -->

  <script src="dist/js/adminlte.min.js"></script>

</body>

</html>
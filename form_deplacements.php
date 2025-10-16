<?php

require_once('Db.php');

//session_start();

is_loggedin();



try {

    //Connexion a la base de donnees

    //$conn = new PDO("mysql:host=$servername;dbname=myalertbookdb", $username, $password);

    $conn = getconnexion();

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



    //Preparer la requete-insert

    $statment_provinces = $conn->prepare("SELECT * FROM province");

    $statment_lanceurs = $conn->prepare("SELECT * FROM organisation");

    $statment_violations = $conn->prepare("SELECT * FROM violation ORDER BY Denomination");



    //Execution de la requete

    $statment_provinces->execute();

    $statment_lanceurs->execute();

    $statment_violations->execute();

    //Recuperation des resultats de la requete

    $provinces = $statment_provinces->fetchAll();

    $lanceurs = $statment_lanceurs->fetchAll();

    $violations = $statment_violations->fetchAll();

    if (isset($_SESSION['provinceuser'])) {

        $pcodeprovince_user = $_SESSION['provinceuser'];

        $statmtcount = $conn->prepare("SELECT COUNT(idalerte) FROM alerte WHERE pcodeprovince=?");
        $statmtcount->execute([$pcodeprovince_user]);
        $row = $statmtcount->fetch();

        /*-------------------------------Calculs de pagination----------------------*/

        $limite = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max($page, 1); // éviter 0 ou négatif
        $offset = ($page - 1) * $limite;

        $limite = (int) $limite;
        $offset = (int) $offset;

        /* $statment = $conn->prepare(
            "SELECT * FROM alerte             
            WHERE pcodeprovince=?   ORDER BY idalerte DESC LIMIT $limite OFFSET $offset"

        );*/

        $statment = $conn->prepare(
            "SELECT * FROM documents             
               ORDER BY id_doc DESC LIMIT $limite OFFSET $offset"

        );

        //$statment->bindValue(':limite', $limite, PDO::PARAM_INT);
        // $statment->bindValue(':offset', $offset, PDO::PARAM_INT);
        //Execution de la requete
        $statment->execute();

        $documents = $statment->fetchAll();


        $statmtcount = $conn->prepare("SELECT COUNT(id_doc) FROM documents");
        $statmtcount->execute();
        $row = $statmtcount->fetch();
        $numrecords = $row[0];




        // $total = $numrecords;
        $total_pages = ceil($numrecords / $limite);
        /*-------------------------------end pagination--------------------------------------- */
    }






    //Test affichage du resultat

    //var_dump($provinces);

} catch (Exception $e) {

    return $e->getMessage();
}





?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alert Book cluster protection</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="dist/css/mycustomstyles.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="datepickerstyle.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- summernote -->
    <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
    <!--<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />-->
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="plugins/select2/css/select2.min.css">

    <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="icon" href="dist/img/favicon.png" type="image/png">
    <style type="text/css">
        body {
            margin-top: 20px;
            background: #eee;
        }


        /** Page Search
 *************************************************** **/
        .search-result {
            padding: 20px 0;
            border-bottom: #eee 1px solid;
        }

        .search-result h4 {
            margin: 0;
            line-height: 20px;
        }

        .search-result p {
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .search-result img {
            float: left;
            margin-right: 10px;
            margin-top: 6px;
        }



        /**    17. Panel
 *************************************************** **/
        /* pannel */
        .panel {
            position: relative;

            background: transparent;

            -webkit-border-radius: 0;
            -moz-border-radius: 0;
            border-radius: 0;

            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            box-shadow: none;
        }

        .panel.fullscreen .accordion .panel-body,
        .panel.fullscreen .panel-group .panel-body {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            bottom: auto !important;
        }

        .panel.fullscreen .panel-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
        }


        .panel>.panel-heading {
            text-transform: uppercase;

            -webkit-border-radius: 0;
            -moz-border-radius: 0;
            border-radius: 0;
        }

        .panel>.panel-heading small {
            text-transform: none;
        }

        .panel>.panel-heading strong {
            font-family: Arial, Helvetica, Sans-Serif;
        }

        .panel>.panel-heading .buttons {
            display: inline-block;
            margin-top: -3px;
            margin-right: -8px;
        }

        .panel-default>.panel-heading {
            padding: 15px 15px;
            background: #fff;
        }

        .panel-default>.panel-heading small {
            color: #9E9E9E;
            font-size: 12px;
            font-weight: 300;
        }

        .panel-clean {
            border: 1px solid #ddd;
            border-bottom: 3px solid #ddd;

            -webkit-border-radius: 0;
            -moz-border-radius: 0;
            border-radius: 0;
        }

        .panel-clean>.panel-heading {
            padding: 11px 15px;
            background: #fff !important;
            color: #000;
            border-bottom: #eee 1px solid;
        }

        .panel>.panel-heading .btn {
            margin-bottom: 0 !important;
        }

        .panel>.panel-heading .progress {
            background-color: #ddd;
        }

        .panel>.panel-heading .pagination {
            margin: -5px;
        }

        .panel-default {
            border: 0;
        }

        .panel-light {
            border: rgba(0, 0, 0, 0.1) 1px solid;
        }

        .panel-light>.panel-heading {
            padding: 11px 15px;
            background: transaprent;
            border-bottom: rgba(0, 0, 0, 0.1) 1px solid;
        }

        .panel-heading a.opt>.fa {
            display: inline-block;
            font-size: 14px;
            font-style: normal;
            font-weight: normal;
            margin-right: 2px;
            padding: 5px;
            position: relative;
            text-align: right;
            top: -1px;
        }

        .panel-heading>label>.form-control {
            display: inline-block;
            margin-top: -8px;
            margin-right: 0;
            height: 30px;
            padding: 0 15px;
        }

        .panel-heading ul.options>li>a {
            color: #999;
        }

        .panel-heading ul.options>li>a:hover {
            color: #333;
        }

        .panel-title a {
            text-decoration: none;
            display: block;
            color: #333;
        }

        .panel-body {
            background-color: #fff;
            padding: 15px;

            -webkit-border-radius: 0;
            -moz-border-radius: 0;
            border-radius: 0;
        }

        .panel-body.panel-row {
            padding: 8px;
        }

        .panel-footer {
            font-size: 12px;
            border-top: rgba(0, 0, 0, 0.02) 1px solid;
            background-color: rgba(0255, 255, 255, 1);

            -webkit-border-radius: 0;
            -moz-border-radius: 0;
            border-radius: 0;
        }

        .text-default {
            color: #c6c6c6 !important;
        }

        .text-danger {
            color: #b92c28 !important;
        }

        .text-warning {
            color: #e38d13 !important;
        }

        .text-info {
            color: #28a4c9 !important;
        }

        .text-primary {
            color: #245580 !important;
        }

        .text-success {
            color: #02B700 !important;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">



    <?php include 'navbar.php'; ?>
    <?php include 'sidebarmenu.php'; ?>















    <!--############################################################################################################-->

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"></h1>


                        <!-- <a href="form_createuser.php" class="btn btn-sm btn-primary">
                            <i class="fas fa fa-plus-circle"></i> ajouter
                        </a>-->

                        <!-- Bouton pour ouvrir la modale -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjout">
                            Nouveau
                        </button>




                        <?php
                        if (isset($_SESSION['success_message'])) { ?>

                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h5><i class="icon fas fa-check"></i> Alert!</h5>
                                <?php echo $_SESSION['success_message']; ?>
                            </div>
                        <?php
                            unset($_SESSION['success_message']);
                        }
                        ?>




                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <!--<li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>-->
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title">Mouvement de populations</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- table start -->


                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"></h3>

                                    <div class="card-tools">
                                        <div class="input-group input-group-sm" style="width: 150px;">
                                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search" hidden>

                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-default" hidden>
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body table-responsive p-0">

                                    <!-- Fenêtre modale -->
                                    <div class="modal fade" id="modalAjout" tabindex="-1" aria-labelledby="alerteModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form id="formDocument" enctype="multipart/form-data" method="post">
                                                    <div class="modal-header">
                                                        <h3 class="modal-title" id="alerteModalLabel">Mouvement de populations</h3>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                    </div>
                                                    <div class="modal-body row g-3">
                                                        <!-- Champs les plus importants -->



                                                        <div class="col-12">
                                                            <label>Date de déplacement</label>
                                                            <div class="form-group">
                                                                <div class="input-group date" id="dateevenement" data-target-input="nearest">
                                                                    <input type="text" class="form-control datetimepicker-input" name="dateevenement" data-target="#dateevenement" />
                                                                    <div class="input-group-append" data-target="#dateevenement" data-toggle="datetimepicker">
                                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-12">

                                                            <label>N° de l'alerte associée</label>

                                                            <input type="text" class="form-control" id="code_alerte" name="code_alerte">

                                                        </div>


                                                        <div class="col-12">
                                                            <label>Type de mouvement</label>
                                                            <select class="form-control" id="type_mouv" name="type_mouv">
                                                                <option value="Pendulaire">Mouvement pendulaire</option>
                                                                <option value="Massif">Mouvement Massif</option>
                                                                <option value="Preventive">Déplacement préventive</option>
                                                                <option value="Retour">Mouvement de retour</option>
                                                                <option value="Autre">Autre</option>


                                                            </select>
                                                        </div>

                                                        <h5 style="color: blue;">Zone de provenance</h5>
                                                        <hr>

                                                        <div class="col-12">

                                                            <label>Province de provenance</label>

                                                            <select class="form-control" id="pcodeprovince" name="pcodeprovince_prov" onchange="FetchTerritoires(this.value)">

                                                                <option value="-">--Province--</option>

                                                                <!--Chargement de la liste des provinces-->

                                                                <?php

                                                                foreach ($provinces as $province) {

                                                                ?>

                                                                    <option value="<?php echo $province['pcodeprovince']; ?>"><?php echo $province['nomprovince']; ?></option>

                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">

                                                            <label>Territoire de provenance</label>

                                                            <select class="form-control" id="pcodeterritoire" name="pcodeterritoire_prov" onchange="FetchZoneSantes(this.value)">

                                                                <option value="-">--Territoire--</option>

                                                            </select>

                                                        </div>

                                                        <div class="form-group">

                                                            <label>Zone de santé de provenance</label>

                                                            <select class="form-control" id="pcodezonesante" name="pcodezonesante_prov">

                                                                <option value="-">--Zone de santé--</option>

                                                            </select>

                                                        </div>




                                                        <div class="col-12">

                                                            <label>Localité/Village de provenance</label>

                                                            <input type="text" class="form-control" id="localite_prov" name="localite_prov">

                                                        </div>

                                                        <h5 style="color: blue;">Zone d'accueil</h5>
                                                        <hr>

                                                        <div class="col-12">

                                                            <label>Province d'accueil</label>

                                                            <select class="form-control" id="pcodeprovince_accl" name="pcodeprovince_accl" onchange="FetchTerritoires_accl(this.value)">

                                                                <option value="-">--Province--</option>

                                                                <!--Chargement de la liste des provinces-->

                                                                <?php

                                                                foreach ($provinces as $province) {

                                                                ?>

                                                                    <option value="<?php echo $province['pcodeprovince']; ?>"><?php echo $province['nomprovince']; ?></option>

                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">

                                                            <label>Territoire d'accueil</label>

                                                            <select class="form-control" id="pcodeterritoire_accl" name="pcodeterritoire_accl" onchange="FetchZoneSantes_accl(this.value)">

                                                                <option value="-">--Territoire--</option>

                                                            </select>

                                                        </div>

                                                        <div class="form-group">

                                                            <label>Zone de santé d'accueil</label>

                                                            <select class="form-control" id="pcodezonesante_accl" name="pcodezonesante_accl">

                                                                <option value="-">--Zone de santé--</option>

                                                            </select>

                                                        </div>




                                                        <div class="col-12">

                                                            <label>Localité/Village d'accueil</label>

                                                            <input type="text" class="form-control" id="localite_accl" name="localite_accl">

                                                        </div>
                                                        <hr>

                                                        <div class="col-md-6">

                                                            <label>Estimation du nombre total de ménages</label>

                                                            <input type="number" class="form-control" id="nbre_menages" name="nbre_menages" value="0" style="text-align: center;">

                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Estimation du nombre total de personnes</label>

                                                            <input type="number" class="form-control" id="nbre_indiv" name="nbre_indiv" value="0" style="text-align: center;">

                                                        </div>

                                                        <div class="form-group">

                                                            <label>Type de logement des déplacés</label>

                                                            <select class="form-control" id="typelogement" name="typelogement">

                                                                <option value="Sans">Sans logement</option>
                                                                <option value="Famille accueil">Famille d'accueil</option>
                                                                <option value="Centre collectif">Centre collectif</option>
                                                                <option value="Site CCCM">Site geré</option>
                                                                <option value="Site spontane">Site spontané</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-12">

                                                            <label>Commentaires/Recommandations</label>

                                                            <textarea class="form-control" id="comments" name="comments"></textarea>

                                                        </div>








                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-success">Enregistrer</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!----------------------------------------CODE EXTERNE/LISTE DES ALERTES-------------------------------------->
                                    <div id="content" class="container">
                                        <div class="panel panel-default">
                                            <div class="panel-body">
                                                <h6 class="nomargin">
                                                    <?php echo $row[0] ?> Alertes
                                                </h6>
                                                <hr class="nomargin-bottom margin-top-10">


                                                <?php

                                                if ($documents != NULL) {





                                                    foreach ($documents as $document) {




                                                        /*  if ($alerte['is_alerte_validee'] == "Oui") {
                                                            $statut_alerte = "Validée";
                                                        } else {
                                                            $statut_alerte = "En attente de validation";
                                                        }
                                                        $numalerte = $alerte['codealerte'];
                                                        $details_alerte = "Soumise par " . $alerte['lanceuralerte'] . " | Localisation: " . $alerte['village'] . " | " . "Severité: " . $alerte['severite_alerte'];

                                                        */

                                                ?>

                                                        <!-- LISTE DES ALERTES -->
                                                        <div class="clearfix search-result"><!-- item -->

                                                            <h4><b><?php echo $document['titre_doc'] ?></b></h4>





                                                            Date de publication: <b><?php echo date('d/m/Y', strtotime($document['datepublication_doc'])) ?></b><br>
                                                            Catégorie :<b><?php echo $document['categorie_doc'] ?></b><br>


                                                            Auteur: <b><?php echo  $document['Auteur_doc'] ?></b><br>

                                                            <div class="dropdown">
                                                                <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    Actions
                                                                </a>

                                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                                    <li><?php echo "<a  href='" . $document['file_doc'] . "' class='dropdown-item' target='_blank'>Télécharger</a>"; ?></li>

                                                                </ul>
                                                            </div>
                                                            <hr>

                                                        </div><!-- /item -->
                                                <?php
                                                    }
                                                }
                                                ?>



                                                <?php
                                                $max_links = 10;
                                                $start = max(1, $page - floor($max_links / 2));
                                                $end = min($start + $max_links - 1, $total_pages);

                                                // Ajuster start si on est proche de la fin
                                                if ($end - $start + 1 < $max_links) {
                                                    $start = max(1, $end - $max_links + 1);
                                                }
                                                ?>


                                                <!--PAGINATION-->
                                                <nav>
                                                    <ul class="pagination">
                                                        <?php if ($page > 1): ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="?page=<?= $page - 1 ?>">«</a>
                                                            </li>
                                                        <?php endif; ?>

                                                        <?php for ($i = $start; $i <= $end; $i++): ?>
                                                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                                            </li>
                                                        <?php endfor; ?>

                                                        <?php if ($page < $total_pages): ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="?page=<?= $page + 1 ?>">»</a>
                                                            </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </nav>
                                                <!--FIN PAGINATION-->





                                                <!-- PAGINATION -->
                                                <!--<div class="text-center margin-top-20">
                                                    <ul class="pagination">
                                                        <li class="disabled"><a href="#">Previous</a></li>
                                                        <li class="active"><a href="#">1</a></li>
                                                        <li><a href="#">2</a></li>
                                                        <li><a href="#">3</a></li>
                                                        <li><a href="#">4</a></li>
                                                        <li><a href="#">5</a></li>
                                                        <li><a href="#">Next</a></li>
                                                    </ul>
                                                </div>-->
                                                <!-- /PAGINATION -->
                                            </div>
                                        </div>

                                    </div>
                                    <!----------------------------------------------------FIN CODE EXTERNE--------------------------------------------------------->


                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                    </div>



                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->

    </div>




    <!--############################################################################################################-->































    <footer class="main-footer">
        <strong>Copyright &copy; 2023 <a href="#">myalertbook</a>.</strong>

        <div class="float-right d-none d-sm-inline-block">
            <b>Version</b> 1.0.0
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/locales/bootstrap-datepicker.fr.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="plugins/select2/js/select2.full.min.js"></script>
    <!--<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="plugins/moment/moment.min.js"></script>
    <script src="plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js"></script>
    <script src="dist/js/mycustomscripts.js"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="dist/js/pages/dashboard.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        /* $('#alerteForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: 'action_insertalerte.php',
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        setTimeout(function() {
                            $('#alerteForm').modal('hide');

                        }, 500);

                        // Afficher une alerte jolie avec SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: 'Alerte enregistrée avec succès !',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        // Réinitialiser le formulaire
                        $('#alerteForm')[0].reset();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue.'

                        });
                    }

                },
                error: function(xhr, status, error) {
                    console.log(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur AJAX',
                        text: 'Vérifie la connexion au serveur.'

                    });
                    alert("Erreur lors de l'enregistrement.");
                }
            });
        });*/
    </script>




    <!--Insertion des donnees ici-->

    <!-- jQuery requis -->




    <script>
        $(function() {

            //Initialize Select2 Elements

            $('.select2').select2()



            //Initialize Select2 Elements

            $('.select2bs4').select2({

                theme: 'bootstrap4'

            })
        })
    </script>

    <script>
        $('#myselect2').select2({

            dropdownParent: $('#alerteModal')

        });
    </script>



    <script>
        function FetchTerritoires(id) {

            $("#pcodeterritoire").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadterritoiresbyprovince.php',

                data: {
                    pcodeprovince: id
                },

                success: function(data) {

                    $("#pcodeterritoire").html(data);

                }

            })

        }



        function FetchChefferies(id) {

            $("#pcodechefferie").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadchefferiebyterritoire.php',

                data: {
                    pcodeterritoire: id
                },

                success: function(data) {

                    $("#pcodechefferie").html(data);

                }

            })



            //Charger les zones de sante

            $.ajax({

                type: 'post',

                url: 'action_loadzonesantebyterritoire.php',

                data: {
                    pcodeterritoire: id
                },

                success: function(data) {

                    $("#pcodezonesante").html(data);

                }

            })

        }



        function FetchGroupements(id) {

            $("#pcodegroupement").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadgroupementsbychefferie.php',

                data: {
                    pcodechefferie: id
                },

                success: function(data) {

                    $("#pcodegroupement").html(data);

                }

            })





        }



        function FetchAiresSante(id) {

            $("#pcodeairesante").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadairesantebyzone.php',

                data: {
                    pcodezonesante: id
                },

                success: function(data) {

                    $("#pcodeairesante").html(data);

                }

            })

        }





        function EnableDisableMvt() {
            $('#mouvement_population').change(function() {
                if ($(this).val() == 'Oui') {
                    $("#mouvementpopulation").find("input,select").prop("disabled", false);
                } else if ($(this).val() == 'Non') {
                    $("#mouvementpopulation").find("input,select").prop("disabled", true);
                }

            });

        }



        //












        function validateTerms() {

            var evsim = document.getElementById('evenementsimilaire');

            var mouvp = document.getElementById('mouvement_population');

            var result = '';

            if (c.checked) {

                result = 'Oui';

                return result;

            } else {

                result = 'Non';

                return result;

            }

        }
    </script>

    <script>
        const alertes = document.getElementById('impact_alerte');
        const choices_alertes = new Choices(alertes, {
            removeItemButton: true,
            placeholderValue: 'Choisissez...',
            searchPlaceholderValue: 'Rechercher...'
        });

        const victimes = document.getElementById('victimes');
        const choices_victimes = new Choices(victimes, {
            removeItemButton: true,
            placeholderValue: 'Choisissez...',
            searchPlaceholderValue: 'Rechercher...'
        });

        const violations = document.getElementById('violations');
        const choices_violations = new Choices(violations, {
            removeItemButton: true,
            placeholderValue: 'Choisissez...',
            searchPlaceholderValue: 'Rechercher...'
        });
    </script>
    <script>
        $('#date_evenement').datepicker({
            format: 'dd/mm/yyyy',
            language: 'fr',
            autoclose: true,
            todayHighlight: true
        });
    </script>

    <script>
        function FetchTerritoires(id) {

            $("#pcodeterritoire").html('');
            $("#pcodeterritoire_accl").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadterritoiresbyprovince.php',

                data: {
                    pcodeprovince: id
                },

                success: function(data) {

                    $("#pcodeterritoire").html(data);
                    $("#pcodeterritoire_accl").html(data);

                }

            })

        }


        function FetchTerritoires_accl(id) {

            // $("#pcodeterritoire").html('');
            $("#pcodeterritoire_accl").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadterritoiresbyprovince.php',

                data: {
                    pcodeprovince: id
                },

                success: function(data) {

                    // $("#pcodeterritoire").html(data);
                    $("#pcodeterritoire_accl").html(data);

                }

            })

        }





        function FetchZoneSantes(id) {

            $("#pcodezonesante").html('');
            $("#pcodezonesante_accl").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadzonesantebyterritoire.php',

                data: {
                    pcodeterritoire: id
                },

                success: function(data) {

                    $("#pcodezonesante").html(data);
                    $("#pcodezonesante_accl").html(data);

                }

            })

        }


        function FetchZoneSantes_accl(id) {

            // $("#pcodezonesante").html('');
            $("#pcodezonesante_accl").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadzonesantebyterritoire.php',

                data: {
                    pcodeterritoire: id
                },

                success: function(data) {

                    // $("#pcodezonesante").html(data);
                    $("#pcodezonesante_accl").html(data);

                }

            })

        }




        function FetchChefferies(id) {

            $("#pcodechefferie").html('');

            $.ajax({

                type: 'post',

                url: 'action_loadchefferiebyterritoire.php',

                data: {
                    pcodeterritoire: id
                },

                success: function(data) {

                    $("#pcodechefferie").html(data);

                }

            })



            //Charger les zones de sante

            $.ajax({

                type: 'post',

                url: 'action_loadzonesantebyterritoire.php',

                data: {
                    pcodeterritoire: id
                },

                success: function(data) {

                    $("#pcodezonesante").html(data);

                }

            })

        }
    </script>

    <script>
        $(document).ready(function() {










            $('#alerteForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: 'action_insertalerte.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        // alert("Alerte enregistrée !");
                        // Afficher une alerte jolie avec SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: 'Alerte enregistrée avec succès !',
                            timer: 2000,
                            showConfirmButton: false
                        });



                        $('#alerteModal').modal('hide');
                        $('#alerteForm')[0].reset();
                    },
                    error: function() {
                        // alert("Erreur lors de l'enregistrement.");
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur AJAX',
                            text: 'Vérifie la connexion au serveur.'
                        });
                    }
                });
            });









            //----------------------------Inserer un mouvement de population-----------------------------------------
            $('#formDocument').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: 'action_insert_deplacement.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire('Succès', 'Le mouvement ajouté avec succès !', 'success');
                        $('#modalAjout').modal('hide');
                        $('#formDocument')[0].reset();
                        // recharge ou mise à jour de la liste si nécessaire
                    },
                    error: function() {
                        Swal.fire('Erreur', 'Une erreur est survenue.', 'error');
                    }
                });
            });

            //----------------------------Fin insertion document----------------------------------------










            //----------------------------------Approuver une alerte--------------------------------------------
            $('.valider-alerte').on('click', function(e) {
                e.preventDefault();
                const idAlerte = $(this).data('id');

                Swal.fire({
                    title: 'Validation alerte',
                    text: "Voulez-vous vraiment valider cette alerte ?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'action_validerunealerte.php',
                            type: 'POST',
                            data: {
                                idalerte: idAlerte
                            },
                            success: function(response) {
                                if (response === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Succès',
                                        text: 'L\'alerte a été validée avec succès !'
                                    }).then(() => {
                                        location.reload(); // facultatif : recharger la page
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erreur',
                                        text: 'Impossible de valider l\'alerte.'
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur AJAX',
                                    text: 'Un problème est survenu lors de la requête.'
                                });
                            }
                        });
                    }
                });
            });

            //---------------------------------------------------------------------------------------------------
            //--------------------------------Debut charger une alerte pour edition-------------------------------

            // 1. Charger les données dans la modale
            $('.btn-edit').on('click', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                $.ajax({
                    url: 'action_getalertedit.php',
                    type: 'POST',
                    data: {
                        idalerte: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        // Remplir la modale
                        $('#edit_idalerte').val(data.idalerte);
                        $('#dateevenement_edit').val(data.dateevenement_edit);
                        $('#codealerte').val(data.codealerte);
                        $('#typeevement_edit').val('typeevement');
                        $('#edit_description').val(data.descriptionfaits);

                        // Afficher la modale
                        $('#modalEditAlerte').modal('show');
                    },
                    error: function() {
                        Swal.fire('Erreur', 'Impossible de récupérer les données.', 'error');
                    }
                });
            });

            //--------------------------------Fin chargement alerte pour edition-------------------------------------



















            // alert("Ceci est une alerte en jQuery!");
            $("#mouvementpopulation").find("input,select").prop("disabled", true);
            // $('#date_event_sim').find("input,select").prop('disabled', true);

            /* Cache ou affiche le champ "Raison inaccessibilite" en fonction du champ accessibilite_zone*/
            $('#accessibilite_zone').on('change', function() {

                var valeur = $(this).val();
                if (valeur === 'accessible') {
                    $('#raisons_inaccessible').fadeOut();

                } else {
                    $('#raisons_inaccessible').fadeIn(); // ou .show()
                }
            });


            /* Cache ou affiche le champ "Date dernier evenement similaire" en fonction du champ Evenements similaire recents?*/
            $('#evenementsimilaire').on('change', function() {

                var valeur = $(this).val();
                if (valeur === 'Oui') {
                    $('#date_event_sim').fadeIn(); //afficher le div

                } else {
                    $('#date_event_sim').fadeOut(); // cacher le div
                    $('#date_evenementsimilaire').val('');
                }
            });

            /* Cache ou affiche le champ "Date dernier evenement similaire" en fonction du champ Evenements similaire recents?*/
            $('#occupant').on('change', function() {

                var valeur = $(this).val();
                if (valeur === 'FARDC' || $(this).val() === 'PNC') {
                    $('#position_forces').fadeOut(); //afficher le div
                    $('#position_forces').val('Non_Applicable');


                } else {
                    $('#position_forces').fadeIn(); // cacher le div

                }
            });



            $('#mouvement_population').on('change', function() {

                var valeur = $(this).val();
                if (valeur === 'Non') {
                    $('#details_mouvementpopulation').fadeOut(); //afficher le div
                    $('#typemouvement').val('Aucun');


                } else {
                    $('#details_mouvementpopulation').fadeIn(); // cacher le div

                }
            });



        });
    </script>



</body>

</html>
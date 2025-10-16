<?php

require_once('Db.php');


if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}


is_loggedin();



try {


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

        $statment = $conn->prepare(
            "SELECT * FROM alerte             
            WHERE pcodeprovince=?   ORDER BY idalerte DESC LIMIT $limite OFFSET $offset"

        );

        //$statment->bindValue(':limite', $limite, PDO::PARAM_INT);
        // $statment->bindValue(':offset', $offset, PDO::PARAM_INT);
        //Execution de la requete
        $statment->execute([$pcodeprovince_user]);

        $alertes = $statment->fetchAll();


        $statmtcount = $conn->prepare("SELECT COUNT(idalerte) FROM alerte WHERE pcodeprovince=?");
        $statmtcount->execute([$pcodeprovince_user]);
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
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#alerteModal">
                            Nouvelle alerte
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
                        <h3 class="card-title">Liste des alertes</h3>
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
                                    <div class="modal fade" id="alerteModal" tabindex="-1" aria-labelledby="alerteModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form id="alerteForm" method="post">
                                                    <div class="modal-header">
                                                        <h3 class="modal-title" id="alerteModalLabel">Ajouter une alerte</h3>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                    </div>
                                                    <div class="modal-body row g-3">
                                                        <!-- Champs les plus importants -->
                                                        <h5 style="color: blue;">1.Informations générales</h5>
                                                        <hr>

                                                        <div class="col-md-6">
                                                            <label>Date de l'évenement</label>
                                                            <div class="form-group">
                                                                <div class="input-group date" id="dateevenement" data-target-input="nearest">
                                                                    <input type="text" class="form-control datetimepicker-input" name="dateevenement" data-target="#dateevenement" />
                                                                    <div class="input-group-append" data-target="#dateevenement" data-toggle="datetimepicker">
                                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Date de rapportage:</label>
                                                            <div class="form-group">
                                                                <div class="input-group date" id="daterapportage" data-target-input="nearest">
                                                                    <input type="text" class="form-control datetimepicker-input" name="daterapportage" data-target="#daterapportage" />
                                                                    <div class="input-group-append" data-target="#daterapportage" data-toggle="datetimepicker">
                                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>





                                                        <div class="col-md-6">
                                                            <label>Lanceur d'alerte</label>
                                                            <select class="form-control" id="lanceur" name="lanceur">
                                                                <option value="-">--Organisation--</option>
                                                                <!--Chargement de la liste des provinces-->
                                                                <?php
                                                                foreach ($lanceurs as $lanceur) {
                                                                ?>
                                                                    <option value="<?php echo $lanceur['sigleorganisation']; ?>"><?php echo $lanceur['denomination']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>


                                                        <div class="col-md-6">

                                                            <label>Source d'information</label>

                                                            <select class="form-control" id="sourceinfo" name="sourceinfo">

                                                                <option value="-">--Source--</option>

                                                                <option value="AUTHORITEs">AUTORITES</option>

                                                                <option value="HUMANITAIRES">HUMANITAIRES</option>

                                                                <option value="SOCIETE CIVILE">SOCIETE CIVILE</option>

                                                                <option value="AUTRE">AUTRE</option>

                                                            </select>

                                                        </div>


                                                        <div class="col-12">

                                                            <label>Détails sur la source</label>

                                                            <input type="text" class="form-control" id="detailsourceinfo" name="detailsourceinfo">

                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Type d'évenement</label>

                                                            <select class="form-control" id="typeevement" name="typeevement">



                                                                <option value="Attaques et affrontements armes">Affrontements armés</option>

                                                                <option value="Incursion ou attaque directe contre des civils">Incursion ou attaque directe contre des civils</option>

                                                                <option value="Crépitement des balles">Crépitement des balles</option>

                                                                <option value="Embuscade ou braquage sur la route">Embuscade ou braquage sur la route</option>
                                                                <option value="Enlevement ou Kidnaping">Enlevement ou Kidnaping</option>

                                                                <option value="Conflit Intercommunautaire">Conflit Intercommunautaire</option>

                                                                <option value="Conflits fonciers">Conflits fonciers</option>

                                                                <option value="Conflit dans le pays limitrophe">Conflit dans le pays limitrophe</option>

                                                                <option value="Lutte de pouvoir coutumier">Lutte de pouvoir coutumier</option>

                                                                <option value="Conflits de controle des carrés miniers">Conflits de controle des carrés miniers</option>

                                                                <option value="Tensions politiques">Tensions politiques</option>

                                                                <option value="Conflits agro-pastorale ou de transhumance">Conflits agro-pastorale ou de transhumance</option>

                                                                <option value="Inondations">Inondations</option>

                                                                <option value="Pluies torrentielles">Pluies torrentielles</option>

                                                                <option value="Tremblement de terre">Tremblement de terre</option>

                                                                <option value="Glissement de terrain ou Eboulement">Glissement de terrain ou Eboulement</option>

                                                                <option value="Mouvement des militaires">Mouvement des militaires</option>

                                                                <option value="Tracasseries">Tracasseries</option>
                                                                <option value="Autre preciser">A préciser par avant approbation</option>



                                                            </select>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Severité</label>

                                                            <select class="form-control" id="severite_alerte" name="severite_alerte">

                                                                <option value="mineur">Mineure</option>

                                                                <option value="moderee">Moderée</option>

                                                                <option value="critique">Critique</option>

                                                            </select>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Evenement similaire dans la zone récemment ?</label>

                                                            <select class="form-control" id="evenementsimilaire" name="evenementsimilaire" style="width: 100%;" onchange="EnableEvenementSimilaire()">
                                                                <option value="Non">NON</option>
                                                                <option value="Oui">OUI</option>

                                                            </select>
                                                        </div>



                                                        <div class="col-md-6" id="date_event_sim" style="display: none;">
                                                            <label>Date de l'évenement:</label>
                                                            <div class="form-group">
                                                                <div class="input-group date" id="dateevenementsimilaire" data-target-input="nearest">
                                                                    <input id="dateevenementsimilaire" type="text" class="form-control datetimepicker-input" name="dateevenementsimilaire" data-target="#dateevenementsimilaire" />
                                                                    <div class="input-group-append" data-target="#dateevenementsimilaire" data-toggle="datetimepicker">
                                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>






                                                        <div class="col-12">
                                                            <label>Description des faits <span style="color:red" class="required">*</span></label>
                                                            <textarea name="descriptionfaits" class="form-control" placeholder="Description des faits" rows="3"></textarea>
                                                        </div>

                                                        <div class="col-12">
                                                            <label>Impact de l'alerte</label>

                                                            <select id="impact_alerte" class="form-control" multiple name="impact_alerte[]" style="width: 100%;">

                                                                <option value="AUGMENTATION DES PRIX">AUGMENTATION DES PRIX</option>

                                                                <option value="EPIDEMIES">EPIDEMIES</option>

                                                                <option value="LIMITATION DES MOUVEMENTS">LIMITATION DES MOUVEMENTS</option>

                                                                <option value="MALNUTRITION">MALNUTRITION</option>

                                                                <option value="PERTE DACCES AUX SERVICES ET AUX BIENS">PERTE D'ACCES AUX SERVICES ET AUX BIENS</option>

                                                                <option value="PERTE DE LOGEMENT">PERTE DE LOGEMENT</option>

                                                                <option value="MOUVEMENT DE POPULATION">MOUVEMENT DE POPULATION</option>

                                                                <option value="PROBLEMATIQUE DE PROTECTION">PROBLEMATIQUE DE PROTECTION</option>

                                                                <option value="AUTRE">AUTRE</option>

                                                            </select>
                                                        </div>




                                                        <div class="col-md-6">
                                                            <label>Quelle force occupe la zone actuellement</label>

                                                            <select class="form-control" id="occupant" name="occupant" onchange="ChargerPositionForces()">

                                                                <option value="-">--Occupant--</option>

                                                                <option value="FARDC">FARDC</option>

                                                                <option value="PNC">PNC</option>

                                                                <option value="MILICIENS">MILICIENS</option>

                                                                <option value="AUTRE">AUTRE</option>

                                                                <option value="AUCUNE">AUCUNE FORCE</option>
                                                                <option value="M23">M23</option>

                                                            </select>
                                                        </div>








                                                        <div class="col-md-6" id="positinfrdcproche">
                                                            <label><b>Position des forces régulières</b><i>(FARDC,PNC)</i></label>



                                                            <select class="form-control" id="position_forces" name="positinfrdcproche" style="display: none;">
                                                                <option value="-">--Distance--</option>
                                                                <option value="Non_Applicable">Non Applicable</option>


                                                                <option value="Moins_1Km">Moins de 1Km</option>

                                                                <option value="1_3Km">Entre 1 et 3 Km</option>

                                                                <option value="Plus_3Km">Plus de 3Km</option>



                                                            </select>
                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Accessibilité de la zone</label>

                                                            <select class="form-control" name="accessibilite_zone" id="accessibilite_zone" onchange="LoadRaisonInaccessible()">

                                                                <option value="accessible">Pas de problème</option>

                                                                <option value="difficile">Accès difficile</option>

                                                                <option value="inaccessible">Inaccessible</option>

                                                                <option value="inconnu">Je ne sais pas</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-6" id="raisons_inaccessible" style="display: none;">

                                                            <label>Raison de l'inaccessibilite</label>

                                                            <select class="form-control" name="raison_inaccessibilite" id="raison_inaccessibilite">
                                                                <option value="-">--Raison inaccessibilité--</option>

                                                                <option value="affrontement">Affrontements en cours</option>

                                                                <option value="insecurite">Insecurité</option>

                                                                <option value="pont_casse">Pont cassé</option>

                                                                <option value="route_impraticable">Route impraticable</option>

                                                                <option value="autre">Autre</option>

                                                            </select>

                                                        </div>

                                                        <h5 style="color: blue;">2.Localisation de l'alerte</h5>
                                                        <hr>

                                                        <div class="col-md-6">

                                                            <label>Province</label>

                                                            <select class="form-control" id="pcodeprovince" name="pcodeprovince" onchange="FetchTerritoires(this.value)">

                                                                <option value="-">--Province--</option>

                                                                <!--Chargement de la liste des provinces-->

                                                                <?php

                                                                foreach ($provinces as $province) {

                                                                ?>

                                                                    <option value="<?php echo $province['pcodeprovince']; ?>"><?php echo $province['nomprovince']; ?></option>

                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Territoire</label>

                                                            <select class="form-control" id="pcodeterritoire" name="pcodeterritoire" onchange="FetchChefferies(this.value)">

                                                                <option value="-">--Territoire--</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Chefferie</label>

                                                            <select class="form-control" id="pcodechefferie" name="pcodechefferie" onchange="FetchGroupements(this.value)">

                                                                <option value="-">--Chefferie--</option>

                                                            </select>

                                                        </div>


                                                        <div class="col-md-6">

                                                            <label>Groupement</label>

                                                            <select class="form-control" id="pcodegroupement" name="pcodegroupement">

                                                                <option value="-">--Groupement--</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Zone de santé</label>

                                                            <select class="form-control" id="pcodezonesante" name="pcodezonesante" onchange="FetchAiresSante(this.value)">

                                                                <option value="-">--Zone de santé--</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Aire de santé</label>

                                                            <select class="form-control" id="pcodeairesante" name="pcodeairesante">

                                                                <option value="-">--Aire de santé--</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-12">

                                                            <label>Village/Localité</label><span style="color:red" class="required">*</span></label></label>

                                                            <input type="text" class="form-control" id="village" name="village">

                                                            <span class="text-danger"><?php if (!empty($_SESSION['errors'])) echo $_SESSION['errors'] ?></span>

                                                        </div>

                                                        <div class="col-12">

                                                            <label><b>Sur quel axe</b><i>(ex: Kalemie-Nyunzu)</i></label>

                                                            <input type="text" class="form-control" id="axealerte" name="axealerte">

                                                        </div>

                                                        <h5 style="color: blue;">3.Profil des personnes affectées</h5>
                                                        <hr>
                                                        <div class="col-md-6">

                                                            <label>Profils des personnes affectés</label>

                                                            <select class="form-control" multiple id="victimes" name="victimes[]" style="width: 100%;">


                                                                <option value="-">--Profil--</option>

                                                                <option value="Residents">Résidents</option>

                                                                <option value="PDI">Déplacés</option>

                                                                <option value="Retournes">Retournés</option>

                                                                <option value="Refugies">Refugiés</option>

                                                                <option value="Rapatrie">Rapatriés</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <label>Autres groupes affectés</label>

                                                            <input type="text" class="form-control" id="autre_victime" name="autre_victime">

                                                        </div>

                                                        <h5 style="color: blue;">4.Auteurs presumés</h5>

                                                        <hr>
                                                        <div class="col-md-6">

                                                            <label>Principal auteur présumé</label>

                                                            <select class="form-control" id="auteurpresume" name="auteurpresume">

                                                                <option value="-">--Auteur--</option>

                                                                <option value="AUCUN">Aucun auteur connu</option>

                                                                <option value="ADF_NALU">ADF/NALU</option>

                                                                <option value="AFP">AFP</option>

                                                                <option value="AMKA JESHI">Amka Jeshi</option>

                                                                <option value="ANR">ANR</option>

                                                                <option value="APCLS">APCLS</option>

                                                                <option value="APR">APR</option>



                                                                <option value="Autorite_Locale">Autorite locale</option>

                                                                <option value="Bandits">Bandis</option>

                                                                <option value="Biloze_Bishambuke">Biloze Bishambuke</option>

                                                                <option value="CNRD_Ubwiyunge">CNRD_Ubwiyunge</option>

                                                                <option value="CODECO">CODECO</option>

                                                                <option value="EXP">EXP</option>



                                                                <option value="FAP">FAP</option>

                                                                <option value="FRDC">FRDC</option>

                                                                <option value="FDLR">FDLR</option>

                                                                <option value="FNL">FNL</option>

                                                                <option value="FPIC">FPIC</option>

                                                                <option value="FPJC">FPJC</option>



                                                                <option value="FPLC">FPLC</option>

                                                                <option value="FRF">Front des Républicains et Fédéralistes</option>

                                                                <option value="Front_Nat_Lib">Front National de Libération</option>

                                                                <option value="FRPI">FRPI</option>

                                                                <option value="Garde_Parc">Gardes parc</option>

                                                                <option value="Goupe_arme_inconnu">Groupe armé inconnu</option>



                                                                <option value="Groupe_MAZOUT">FPLC</option>

                                                                <option value="FRF">Front des Républicains et Fédéralistes</option>

                                                                <option value="Front_Nat_Lib">Front National de Libération</option>

                                                                <option value="FRPI">FRPI</option>

                                                                <option value="Garde_Parc">Gardes parc</option>

                                                                <option value="Goupe_arme_inconnu">Groupe armé inconnu</option>

                                                                <option value="Groupe MAZOUT">Groupe MAZOUT</option>

                                                                <option value="Gumino">Gumino</option>

                                                                <option value="Inconnu">Inconnu</option>

                                                                <option value="JKK/CCCRD">JKK/CCCRD</option>

                                                                <option value="LRA">LRA</option>

                                                                <option value="M23">M23</option>

                                                                <option value="Mai Mai">Mai Mai</option>

                                                                <option value="Mbororo">Mbororo</option>

                                                                <option value="MILITAIRES ANGOLAIS">MILITAIRES ANGOLAIS</option>

                                                                <option value="MLL">MLL</option>

                                                                <option value="MLP">MLP</option>

                                                                <option value="MOBONDO">MOBONDO</option>

                                                                <option value="NDC">NDC</option>

                                                                <option value="Nyatura">Nyatura</option>

                                                                <option value="PERCI">PERCI</option>

                                                                <option value="PNC">PNC</option>

                                                                <option value="Population civile">Population civile</option>

                                                                <option value="Raia Mutomboki">Raia Mutomboki</option>

                                                                <option value="RNL">RNL</option>

                                                                <option value="SPLA">SPLA</option>

                                                                <option value="Twigwaneho">Twigwaneho</option>

                                                                <option value="UDPC">UDPC</option>

                                                                <option value="UPDF">UPDF</option>

                                                                <option value="ZAIRE">ZAIRE</option>

                                                            </select>

                                                        </div>
                                                        <div class="col-md-6">

                                                            <label>Plus d'informations sur auteurs</label>

                                                            <input type="text" class="form-control" id="autre_auteur" name="autre_auteur">

                                                        </div>




                                                        <div class="col-12">

                                                            <label>L'événement a-t-il déclenché un mouvement de population ?</label>

                                                            <select class="form-control" id="mouvement_population" name="mouvement_population" style="width: 100%;" onchange="EnableDisableMvt()">
                                                                <option value="Non" selected>NON</option>
                                                                <option value="Oui">OUI</option>

                                                            </select>

                                                        </div>

                                                        <div class="row" id="details_mouvementpopulation" style="display: none;">

                                                            <h5 style="color: blue;">5.Mouvement de population & Violations</h5>

                                                            <hr>


                                                            <div class="col-md-6"></div>

                                                            <div class="col-md-6">

                                                                <label>Quel type de mouvement</label>

                                                                <select class="form-control" id="typemouvement" name="typemouvement">

                                                                    <option value="Aucun">--Type--</option>

                                                                    <option value="Pendulaire">Pendulaire</option>

                                                                    <option value="Massif">Massif</option>

                                                                    <option value="Preventif">Préventif</option>

                                                                    <option value="Perle">Perle</option>

                                                                    <option value="Autre">Autre</option>

                                                                </select>

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Localite/Village de provenance <span style="color:red" class="required">*</span></label>

                                                                <input type="text" class="form-control" id="village_provenance" name="village_provenance">

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Localite/Village d'accueil <span style="color:red" class="required">*</span></label>

                                                                <input type="text" class="form-control" id=" village_accueil" name=" village_accueil">

                                                            </div>
                                                            <div>

                                                            </div>
                                                            <hr>
                                                            <p style="color: #c05839;">Ici, si vous n'avez pas les statistiques détaillées, mettez juste des zéros partout, les superviseurs vont compléter ces informations après triangulation</p>
                                                            <hr>

                                                            <div class="col-md-6">

                                                                <label>Nombre total de ménages</label>

                                                                <input type="number" class="form-control" id=" nbre_menages" name="nbre_menages" value="0" style="text-align: center;">

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Nombre total de personnes</label>

                                                                <input type="number" class="form-control" id=" nbre_personnes" name="nbre_personnes" value="0" style="text-align: center;">

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Nombre de femmes</label>

                                                                <input type="number" class="form-control" id=" nbre_femmes" name="nbre_femmes" value="0" style="text-align: center;">

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Nombre d'hommes</label>

                                                                <input type="number" class="form-control" id=" nbre_hommes" name="nbre_hommes" value="0" style="text-align: center;">

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Nombre de filles</label>

                                                                <input type="number" class="form-control" id="nbre_filles" name="nbre_filles" value="0" style="text-align: center;">

                                                            </div>



                                                            <div class="col-md-6">

                                                                <label>Nombre de garçons</label>

                                                                <input type="number" class="form-control" id="nbre_garcons" name="nbre_garcons" value="0" style="text-align: center;">

                                                            </div>





                                                        </div>

                                                        <div class="form-group">

                                                            <label>Violations commises</label>

                                                            <select class="form-control" multiple id="violations" name="violations[]" style="width: 100%;">



                                                                <!--Chargement de la liste des provinces-->

                                                                <?php

                                                                foreach ($violations as $violation) {

                                                                ?>

                                                                    <option value="<?php echo $violation['Denomination']; ?>"><?php echo $violation['Denomination']; ?></option>

                                                                <?php } ?>

                                                            </select>

                                                        </div>


                                                        <div class="col-12">

                                                            <label>Recommandations</label>

                                                            <textarea class="form-control" name="recommandations" id="recommandations" rows="3" placeholder="Tapez ici ..."></textarea>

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

                                                if ($alertes != NULL) {





                                                    foreach ($alertes as $alerte) {




                                                        if ($alerte['is_alerte_validee'] == "Oui") {
                                                            $statut_alerte = "Validée";
                                                        } else {
                                                            $statut_alerte = "En attente de validation";
                                                        }
                                                        $numalerte = $alerte['codealerte'];
                                                        $details_alerte = "Soumise par " . $alerte['lanceuralerte'] . " | Localisation: " . $alerte['village'] . " | " . "Severité: " . $alerte['severite_alerte'];



                                                ?>

                                                        <!-- LISTE DES ALERTES -->
                                                        <div class="clearfix search-result"><!-- item -->

                                                            <h4><a href="form_detailalerte.php?numalerte=<?php echo $alerte['codealerte'] ?>" method="get" class="nav-link active">Alerte N° <b><?php echo $alerte['codealerte'] ?></b></a></h4>





                                                            Date de soumission: <b><?php echo date('d/m/Y', strtotime($alerte['dateevenement'])) ?></b><br>
                                                            Catégorie :<b><?php echo $alerte['typeevement'] ?></b><br>

                                                            <?php echo  $details_alerte ?><br>
                                                            Statut: <b><?php echo  $statut_alerte ?></b><br>
                                                            Point focal: <b><?php echo  $alerte['created_by'] ?></b><br>
                                                            <div class="dropdown">
                                                                <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    Actions
                                                                </a>

                                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">


                                                                    <li><a class="dropdown-item" href="form_detailalerte.php?numalerte=<?php echo $alerte['codealerte'] ?>" method="get" class="nav-link active">Editer l'alerte</a></li>
                                                                    <li><a href="#" class="dropdown-item valider-alerte" data-id="<?= $alerte['idalerte'] ?>">Valider l'alerte</b></a></li>


                                                                    <li><a class="dropdown-item" href="form_listviolations.php?numalerte=<?php echo $alerte['codealerte'] ?>" method="get" class="nav-link active">Violations</a></li>
                                                                    <li><a class="dropdown-item" href="#">Mouvement de population</a></li>
                                                                    <li><a class="dropdown-item" href="#">Référencements</a></li>
                                                                    <li><a class="dropdown-item" href="#">Réponses</a></li>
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
        $(document).ready(function() {


            $(function() {
                $('#alerteForm').on('submit', function(e) {
                    e.preventDefault();

                    $.ajax({
                        url: 'action_insertalerte.php',
                        method: 'POST',
                        data: $(this).serialize(),
                        dataType: 'json',
                        success: function(res) {
                            if (res && res.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès',
                                    text: res.message || 'Alerte enregistrée avec succès !',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                $('#alerteModal').modal('hide');
                                $('#alerteForm')[0].reset();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Échec de l’insertion',
                                    text: (res && res.message) ? res.message : 'Insertion non effectuée.'
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur serveur',
                                text: xhr.responseText || 'Vérifie la connexion au serveur.'
                            });
                        }
                    });
                });
            });




            /* $('#alerteForm').on('submit', function(e) {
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
             });*/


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
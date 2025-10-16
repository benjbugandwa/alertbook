<?php

require_once('Db.php');
session_start();
is_loggedin();

//$province_user = $_SESSION['pcode_province'];

if (isset($_SESSION['provinceuser'])) {

  $province_user = $_SESSION['provinceuser'];
  //echo $province_user;

  try {
    //Connexion a la base de donnees
    //$conn = new PDO("mysql:host=$servername;dbname=myalertbookdb", $username, $password);
    $conn = getconnexion();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //Preparer la requete-insert
    $graph_by_organisation = $conn->prepare("SELECT lanceuralerte,count(codealerte) AS nbr_alerte FROM alerte WHERE pcodeprovince=? AND  dateevenement >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH) GROUP BY lanceuralerte");
    $graph_by_territoire = $conn->prepare("SELECT t.nomterritoire,count(a.codealerte) AS nbre_alerte FROM alerte AS a INNER JOIN territoire as t ON a.pcodeterritoire=t.pcodeterritoire WHERE a.pcodeprovince=? AND dateevenement >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH) GROUP BY t.nomterritoire");
    $graph_by_evenement = $conn->prepare("SELECT typeevement,count(codealerte) as nbre_alerte FROM alerte WHERE pcodeprovince=? AND dateevenement >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH) GROUP BY typeevement  order by nbre_alerte desc");
    $graph_by_sexe = $conn->prepare("SELECT sum(filles0a4ans)+sum(filles5a11ans)+sum(filles12a17ans)+sum(femmes18a59ans)+sum(femmes60plus) as femmes, sum(garcons0a4ans)+sum(garcons5a11ans)+sum(garcons12a17ans)+sum(hommes18a59ans)+sum(hommes60plus) as hommes FROM violationalerte");
    $graph_by_month = $conn->prepare("SELECT DATE_FORMAT(dateevenement, '%Y-%m') AS mois, COUNT(*) AS total_alertes FROM alerte WHERE pcodeprovince=? AND  dateevenement >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY mois ORDER BY mois;");








    //Execution de la requete
    $graph_by_organisation->execute([$province_user]);
    $graph_by_territoire->execute([$province_user]);
    $graph_by_evenement->execute([$province_user]);
    $graph_by_sexe->execute();
    $graph_by_month->execute([$province_user]);

    $nbr_alertes = $conn->prepare("SELECT COUNT(idalerte) FROM alerte WHERE pcodeprovince=?");
    $nbr_alertes->execute([$province_user]);
    $row_t = $nbr_alertes->fetch();

    $total_alertes = $row_t[0];

    $stmt_prov = $conn->prepare("SELECT nomprovince FROM province WHERE pcodeprovince=?");
    $stmt_prov->execute([$province_user]);
    $province = $stmt_prov->fetchAll();


    $status_alerte = "Oui";
    $nbr_alertes_validees = $conn->prepare("SELECT COUNT(idalerte) FROM alerte WHERE is_alerte_validee=? AND pcodeprovince=?");
    $nbr_alertes_validees->execute([$status_alerte, $province_user]);
    $row_v = $nbr_alertes_validees->fetch();
    $total_alertes_validees = $row_v[0];

    $status_alerte = "Non";
    $nbr_alertes_pending = $conn->prepare("SELECT COUNT(idalerte) FROM alerte WHERE is_alerte_validee=? AND pcodeprovince=?");
    $nbr_alertes_pending->execute([$status_alerte, $province_user]);
    $row_p = $nbr_alertes_pending->fetch();
    $total_alertes_pending = $row_p[0];

    /*

    */







    //Recuperation des resultats de la requete
    $data_org = $graph_by_organisation->fetch();


    $org_names = array();
    $nbre_org = array();

    $territoire_names = array();
    $nbre_territoire = array();

    while ($row = $graph_by_organisation->fetch()) {

      $org_names[] = $row["lanceuralerte"];
      $nbre_org[] = $row["nbr_alerte"];
    }

    while ($row = $graph_by_territoire->fetch()) {

      $territoire_names[] = $row["nomterritoire"];
      $nbre_territoire[] = $row["nbre_alerte"];
    }

    while ($row = $graph_by_evenement->fetch()) {

      $typeevent_names[] = $row["typeevement"];
      $nbre_partype[] = $row["nbre_alerte"];
    }

    while ($row = $graph_by_sexe->fetch()) {

      $femmes[] = $row["femmes"];
      $hommes[] = $row["hommes"];
    }
    $data_sexe = array_merge($femmes, $hommes);


    //mois
    while ($row = $graph_by_month->fetch()) {

      $labels_month[] = $row["mois"];
      $values_month[] = $row["total_alertes"];
    }
  } catch (Exception $e) {
    return $e->getMessage();
  }
}





?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tendances</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Bootstrap4 Duallistbox -->
  <link rel="stylesheet" href="plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
  <!-- BS Stepper -->
  <link rel="stylesheet" href="plugins/bs-stepper/css/bs-stepper.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="plugins/dropzone/min/dropzone.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.css" />
  <link rel="stylesheet" href="dist/css/mydashboard.css" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
    crossorigin="anonymous" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    crossorigin="anonymous" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
    integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
    crossorigin="anonymous" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
    integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
    crossorigin="anonymous" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
    integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
    crossorigin="anonymous"
    media="print"
    onload="this.media='all'" />

  <style>
    h1.rgb_red_value {
      /* sets the color of h1 element to red */
      color: rgb(255, 0, 0);
    }
  </style>

  <link rel="icon" href="dist/img/favicon.png" type="image/png">
</head>

<body onload="getLocation();" class="hold-transition sidebar-mini">
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">

        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="#" class="nav-link"></a>
        </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
          <a class="nav-link" data-widget="navbar-search" href="#" role="button">
            <i class="fas fa-search"></i>
          </a>
          <div class="navbar-search-block">
            <form class="form-inline">
              <div class="input-group input-group-sm">
                <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                  <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                  <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li>


        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
            <i class="fas fa-th-large"></i>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.navbar -->


    <?php include('sidebarmenu.php'); ?>




    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">






              <?php
              if (isset($_SESSION['error_message'])) { ?>




                <div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-ban"></i> Alert!</h5>
                  <?php echo $_SESSION['error_message']; ?>
                </div>


              <?php
                unset($_SESSION['error_message']);
              }
              ?>





            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#"></a></li>
                <li class="breadcrumb-item active"></li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">

          <!-- SELECT2 EXAMPLE MMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMM-->









          <div class="card card-secondary">
            <div class="card-header">
              <h3 class="card-title">Tableau de bord | Province: <b><?php echo $province[0]["nomprovince"] ?></b></h3>
            </div>
            <!-- /.card-header -->

            <div class="card-body">


              <!------------------------------------------Chiffres cles-------------------------------------------------->
              <div class="row">
                <div class="col-lg-4 mb-4">
                  <!-- Billing card 1-->
                  <div class="card h-100 border-start-lg border-start-primary">
                    <div class="card-body">
                      <div class="small text-muted">Alertes signalées</div>
                      <div class="h3"><b><?php echo $total_alertes ?></b></div>
                      <a class="text-arrow-icon small" href="#!">
                        <!--Switch to yearly billing
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                          <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>-->
                      </a>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 mb-4">
                  <!-- Billing card 2-->
                  <div class="card h-100 border-start-lg border-start-success">
                    <div class="card-body">
                      <div class="small text-muted">Alertes validées</div>
                      <div class="h3"><b><?php echo  $total_alertes_validees ?></b></div>
                      <a class="text-arrow-icon small text-secondary" href="#!">
                        <!--View payment history
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                          <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>-->
                      </a>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 mb-4">
                  <!-- Billing card 3-->
                  <div class="card h-100 border-start-lg border-start-danger">
                    <div class="card-body">
                      <div class="small text-muted">Alertes en attente de validation</div>
                      <div class="h3 d-flex align-items-center"><b><?php echo $total_alertes_pending ?></b></div>
                      <a class="text-arrow-icon small text-success" href="#!">
                        <!--Upgrade plan
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                          <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>-->
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <!-------------------------------------------End chiffres cles----------------------------------------------------------------------------------->







              <div class="row">
                <div class="col-md-6">
                  <div class="card card-primary">
                    <div class="card-header">
                      <h5 class="card-title">Tendance par catégories (3 derniers mois)</h3>
                    </div>
                    <div class="card-body">
                      <canvas id="by_type"></canvas>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="card card-primary">
                    <div class="card-header">
                      <h5 class="card-title">Tendance par territoires (3 derniers mois)</h3>
                    </div>
                    <div class="card-body">
                      <canvas id="by_territoire"></canvas>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="card card-primary">
                    <div class="card-header">
                      <h5 class="card-title">Tendance par organisations (3 derniers mois)</h3>
                    </div>
                    <div class="card-body">
                      <canvas id="by_organisation"></canvas>
                    </div>
                  </div>
                </div>

                <!--<div class="col-md-6">
                  <div class="card card-primary">
                    <div class="card-header">
                      <h5 class="card-title">Populations affectées</h3>
                    </div>
                    <div class="card-body">
                      <canvas id="by_sexe"></canvas>
                    </div>
                  </div>
                </div>-->



                <div class="col-md-6">
                  <div class="card card-primary">
                    <div class="card-header">
                      <h5 class="card-title">Tendance par mois (6 derniers mois)</h3>
                    </div>
                    <div class="card-body">
                      <canvas id="by_month"></canvas>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Content here -->




            </div>








          </div>

        </div>
        <!-- /.container-fluid -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <div class="float-right d-none d-sm-block">
        <b>Version</b> 1.0
      </div>
      <strong>AlertBook 2023 <a href="https://unhcr:org">Cluster protection</a>.</strong>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <script src="plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Select2 -->
  <script src="plugins/select2/js/select2.full.min.js"></script>
  <!-- Bootstrap4 Duallistbox -->
  <script src="plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
  <!-- InputMask -->
  <script src="plugins/moment/moment.min.js"></script>
  <script src="plugins/inputmask/jquery.inputmask.min.js"></script>
  <!-- date-range-picker -->
  <script src="plugins/daterangepicker/daterangepicker.js"></script>
  <!-- bootstrap color picker -->
  <script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- Bootstrap Switch -->
  <script src="plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
  <!-- BS-Stepper -->
  <script src="plugins/bs-stepper/js/bs-stepper.min.js"></script>
  <!-- dropzonejs -->
  <script src="plugins/dropzone/min/dropzone.min.js"></script>

  <!-- ChartJS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- AdminLTE App -->
  <script src="dist/js/adminlte.min.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="dist/js/demo.js"></script>
  <script src="dist/js/mycustomscripts.js"></script>
  <!-- Page specific script -->
  <script>
    $(function() {
      //Initialize Select2 Elements
      $('.select2').select2()

      //Initialize Select2 Elements
      $('.select2bs4').select2({
        theme: 'bootstrap4'
      })

      //Datemask dd/mm/yyyy
      $('#datemask').inputmask('dd/mm/yyyy', {
        'placeholder': 'dd/mm/yyyy'
      })
      //Datemask2 mm/dd/yyyy
      $('#datemask2').inputmask('mm/dd/yyyy', {
        'placeholder': 'mm/dd/yyyy'
      })
      //Money Euro
      $('[data-mask]').inputmask()

      //Date picker
      $('#reservationdate').datetimepicker({
        format: 'L'
      });

      //Date and time picker
      $('#reservationdatetime').datetimepicker({
        icons: {
          time: 'far fa-clock'
        }
      });

      //Date range picker
      $('#reservation').daterangepicker()
      //Date range picker with time picker
      $('#reservationtime').daterangepicker({
        timePicker: true,
        timePickerIncrement: 30,
        locale: {
          format: 'MM/DD/YYYY hh:mm A'
        }
      })
      //Date range as a button
      $('#daterange-btn').daterangepicker({
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
          },
          startDate: moment().subtract(29, 'days'),
          endDate: moment()
        },
        function(start, end) {
          $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
        }
      )

      //Timepicker
      $('#timepicker').datetimepicker({
        format: 'LT'
      })

      //Bootstrap Duallistbox
      $('.duallistbox').bootstrapDualListbox()

      //Colorpicker
      $('.my-colorpicker1').colorpicker()
      //color picker with addon
      $('.my-colorpicker2').colorpicker()

      $('.my-colorpicker2').on('colorpickerChange', function(event) {
        $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
      })

      $("input[data-bootstrap-switch]").each(function() {
        $(this).bootstrapSwitch('state', $(this).prop('checked'));
      })

    })
    // BS-Stepper Init
    document.addEventListener('DOMContentLoaded', function() {
      window.stepper = new Stepper(document.querySelector('.bs-stepper'))
    })

    // DropzoneJS Demo Code Start
    Dropzone.autoDiscover = false

    // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
    var previewNode = document.querySelector("#template")
    previewNode.id = ""
    var previewTemplate = previewNode.parentNode.innerHTML
    previewNode.parentNode.removeChild(previewNode)

    var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
      url: "/target-url", // Set the url
      thumbnailWidth: 80,
      thumbnailHeight: 80,
      parallelUploads: 20,
      previewTemplate: previewTemplate,
      autoQueue: false, // Make sure the files aren't queued until manually added
      previewsContainer: "#previews", // Define the container to display the previews
      clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
    })

    myDropzone.on("addedfile", function(file) {
      // Hookup the start button
      file.previewElement.querySelector(".start").onclick = function() {
        myDropzone.enqueueFile(file)
      }
    })

    // Update the total progress bar
    myDropzone.on("totaluploadprogress", function(progress) {
      document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
    })

    myDropzone.on("sending", function(file) {
      // Show the total progress bar when upload starts
      document.querySelector("#total-progress").style.opacity = "1"
      // And disable the start button
      file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
    })

    // Hide the total progress bar when nothing's uploading anymore
    myDropzone.on("queuecomplete", function(progress) {
      document.querySelector("#total-progress").style.opacity = "0"
    })

    // Setup the buttons for all transfers
    // The "add files" button doesn't need to be setup because the config
    // `clickable` has already been specified.
    document.querySelector("#actions .start").onclick = function() {
      myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
    }
    document.querySelector("#actions .cancel").onclick = function() {
      myDropzone.removeAllFiles(true)
    }
    // DropzoneJS Demo Code End
  </script>

  <script>
    $(document).ready(function() {
      $("#mouvementpopulation").find("input,select").prop("disabled", true);


      $('#dateevenementsimilaire').hide();

      $('#evenementsimilaire').change(function() {
        if ($(this).val() === 'Oui') {
          $('#lbldateventsim').show();
          $('#dateevenementsimilaire').show();
        } else {
          $('#dateevenementsimilaire').hide();
          $('#lbldateventsim').hide();
        }
      });


      $('#mouvement_population').change(function() {
        if ($(this).val() === 'Oui') {
          $("#mouvementpopulation").find("input,select").prop("disabled", false);
        } else {
          $("#mouvementpopulation").find("input,select").prop("disabled", true);
        }
      });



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





    function validateTerms() {
      var evsim = document.getElementById('evenementsimilaire');
      var mouvp = document.getElementById('mouvement_population');
      var result = '';
      if (c.checked) {
        result = 'Oui';
        return result;
      } else {
        result = 'Nom';
        return result;
      }
    }
  </script>

  <script type="text/javascript">
    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
      }
    }

    function showPosition(position) {

      document.querySelector('.myForm input[name="latitude"]').value = position.coords.latitude;
      document.querySelector('.myForm input[name="longitude"]').value = position.coords.longitude;

    }

    function showError(error) {
      switch (error.code) {
        case error.PERMISSION_DENIED:
          //alert("Veuillez autoriser la geolocalisation");
          //location.reload();
          break;
      }
    }
  </script>

  <script>
    const ctx = document.getElementById('by_type');
    const categ_labels = <?php echo json_encode($typeevent_names); ?>; //Convertir le tableau PHP en json
    const categ_values = <?php echo json_encode($nbre_partype); ?>; //Convertir le tableau PHP en json

    //$typeevent_names[]=$row["typeevement"];
    //$nbre_partype[]=$row["nbre_alerte"];


    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: categ_labels, //['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
          label: 'Alertes par catégorie',
          data: categ_values, //[12, 19, 3, 5, 2, 3],
          backgroundColor: 'rgb(0,118,194)',
          borderWidth: 1
        }]
      },
      options: {
        indexAxis: 'y',
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });


    const ctx2 = document.getElementById('by_territoire');


    const territoire_labels = <?php echo json_encode($territoire_names); ?>; //Convertir le tableau PHP en json
    const territoire_values = <?php echo json_encode($nbre_territoire); ?>; //Convertir le tableau PHP en json

    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: territoire_labels, // ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
          label: 'Alertes par territoire',
          data: territoire_values, // [12, 19, 3, 5, 2, 3],
          backgroundColor: 'rgb(0,118,194)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });




    const ctx3 = document.getElementById('by_month');

    //$org_names[]=$row["lanceuralerte"];
    //$nbre_org[]=$row["nbr_alerte"];


    const ctx6 = document.getElementById('by_organisation');
    const org_labels = <?php echo json_encode($org_names); ?>; //Convertir le tableau PHP en json
    const org_values = <?php echo json_encode($nbre_org); ?>; //Convertir le tableau PHP en json

    new Chart(ctx6, {
      type: 'bar',
      data: {
        labels: org_labels, // ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
          label: 'Alertes par organisations',
          data: org_values, // [12, 19, 3, 5, 2, 3],
          backgroundColor: 'rgb(0,118,194)',
          borderWidth: 1
        }]
      },
      options: {

        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });

    /*
        const ctx4 = document.getElementById('by_sexe');



        const sexe_values = ; //Convertir le tableau PHP en json

        new Chart(ctx4, {
          type: 'pie',
          data: {
            labels: ['Femmes', 'Hommes'],
            datasets: [{
              label: 'Alertes par populations affectées',
              data: sexe_values, // [12, 19, 3, 5, 2, 3],
              backgroundColor: ['rgb(0,118,194)', 'lightblue'],
              hoverOffset: 5,
              borderWidth: 1
            }],






          },
          options: {

            scales: {
              y: {
                beginAtZero: true
              }
            }
          }
        });*/




    const month_labels = <?php echo json_encode($labels_month); ?>; //Convertir le tableau PHP en json
    const month_values = <?php echo json_encode($values_month); ?>; //Convertir le tableau PHP en json

    new Chart(ctx3, {
      type: 'line',
      data: {
        labels: month_labels,
        datasets: [{
          label: 'Alertes par mois',
          data: month_values,
          backgroundColor: 'rgb(0,118,194)',
          borderColor: 'rgb(0,118,194)',
          tension: 0,
          fill: false,
          borderWidth: 3
        }]
      },
      options: {

        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });





    //$typeevent_names[]=$row["typeevement"];
    //$nbre_partype[]=$row["nbre_alerte"];
  </script>







</body>

</html>
<?php

require_once('Db.php');
session_start();
//is_loggedin();


try {
  //Connexion a la base de donnees
  //$conn = new PDO("mysql:host=$servername;dbname=myalertbookdb", $username, $password);
  $conn = getconnexion();
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  //Preparer la requete-insert
  $graph_by_organisation = $conn->prepare("SELECT lanceuralerte,count(codealerte) AS nbr_alerte FROM alerte GROUP BY lanceuralerte");
  //$graph_by_organisation=$conn->prepare("SELECT lanceuralerte,codealerte AS nbr_alerte FROM alerte");
  $graph_by_territoire = $conn->prepare("SELECT t.nomterritoire,count(a.codealerte) AS nbre_alerte FROM alerte AS a INNER JOIN territoire as t ON a.pcodeterritoire=t.pcodeterritoire GROUP BY t.nomterritoire");
  $graph_by_evenement = $conn->prepare("SELECT typeevement,count(codealerte) as nbre_alerte FROM alerte GROUP BY typeevement order by nbre_alerte desc");
  $graph_by_sexe = $conn->prepare("SELECT sum(filles0a4ans)+sum(filles5a11ans)+sum(filles12a17ans)+sum(femmes18a59ans)+sum(femmes60plus) as femmes, sum(garcons0a4ans)+sum(garcons5a11ans)+sum(garcons12a17ans)+sum(hommes18a59ans)+sum(hommes60plus) as hommes FROM violationalerte");


  $alertes_recentes = $conn->prepare("SELECT * from alerte as a inner join territoire as t on a.pcodeterritoire=t.pcodeterritoire WHERE a.is_alerte_validee=? ORDER BY a.idalerte DESC LIMIT 0, 5");

  $is_validated = 'Oui';
  //Execution de la requete
  $graph_by_organisation->execute();
  $graph_by_territoire->execute();
  $graph_by_evenement->execute();
  $graph_by_sexe->execute();
  $alertes_recentes->execute([$is_validated]);
  $alertes = $alertes_recentes->fetchAll();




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
  //$graph_by_evenement

  //print_r($data_sexe);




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
  <title>Alertes récentes</title>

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
              <h3 class="card-title">Alertes récentes</h3>
            </div>
            <!-- /.card-header -->

            <div class="card-body">



              <section class="content">
                <div class="row">
                  <div class="col-12" id="accordion">

                    <?php
                    foreach ($alertes as $alerte) { ?>

                      <div class="card card-danger card-outline">
                        <a class="d-block w-100" data-toggle="collapse" href="#collapseOne">
                          <div class="card-header">
                            <h4 class="card-title w-100">
                              <?php echo "le " . date('d/m/Y', strtotime($alerte['dateevenement'])) . " à " . $alerte["village"] . " : " . $alerte["typeevement"] . " (" . $alerte["lanceuralerte"] . ")" ?>

                            </h4>
                          </div>
                        </a>
                        <div id="collapseOne" class="collapse show" data-parent="#accordion">
                          <div class="card-body">
                            <?php echo $alerte["descriptionfaits"] ?>
                            ...Pour plus de détails, connectez-vous <a href="form_login.php">ici</a>
                          </div>
                        </div>
                      </div>
                    <?php } ?>

                    <!--<div class="card card-primary card-outline">
                    <a class="d-block w-100" data-toggle="collapse" href="#collapseTwo">
                        <div class="card-header">
                            <h4 class="card-title w-100">
                                2. Aenean massa
                            </h4>
                        </div>
                    </a>
                    <div id="collapseTwo" class="collapse" data-parent="#accordion">
                        <div class="card-body">
                            Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.
                        </div>
                    </div>
                </div>-->




                  </div>
                </div>
                <div class="row">
                  <div class="col-12 mt-3 text-center">
                    <p class="lead">
                      <a href="contact-us.html">Contactez-nous</a>,
                      Si vous avez besoin de plus d'information sur cette plate-forme<br />
                    </p>
                  </div>
                </div>
              </section>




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

</body>

</html>
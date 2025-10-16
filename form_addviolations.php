<?php
session_start();
require_once('Db.php');
try
{
    //Connexion a la base de donnees
    //$conn = new PDO("mysql:host=$servername;dbname=myalertbookdb", $username, $password);
    $conn=getconnexion();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    //Preparer la requete-insert
   
    $statment_violations=$conn->prepare("SELECT * FROM violation ORDER BY Denomination");

    $statment_violations->execute();

    //Recuperation des resultats de la requete
 
    $violations=$statment_violations->fetchAll();

    //Test affichage du resultat
    //var_dump($provinces);
}
catch(Exception $e){
    return $e->getMessage();
}


?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouvelle alerte</title>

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
  


 





</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="/form_home.php" class="nav-link">Accueil</a>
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

  


<?php include('sidebarmenu.php');?>




  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
              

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
                <h3 class="card-title">Ajouter des violations à l'alerte</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

              <p id="message"></p>
              <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
	                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
	            </div>


              <hr>




              <hr>

              <form method="post" id="form_violation">
  <div class="container">
    <div class="row">
      
    
    <input class="form-control" type="text" name="codealerte" id="codealerte" value="<?php echo $_GET['code_alerte'];?>" hidden>
    
    <label class="form-control" for="comment">Violations:</label>
    <select class="form-control" name="codeviolation" id="codeviolation">
                                                            <!--Chargement de la liste des provinces-->
                                                <?php  
                                                foreach($violations as $violation)  {
                                                ?>  
                                                <option  value="<?php echo $violation['CodeViolation'];?>"><?php echo $violation['Denomination']; ?></option>
                                                <?php } ?>
                                            </select>
    
    <div class="col-md-6">

        <div class="form-group">
          <label for="filles0a4ans">Filles de 0 à 4 ans:</label>
          <input type="number" id="filles0a4ans" name="filles0a4ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="filles5a11ans">Filles de 5 à 11 ans:</label>
          <input type="number" id="filles5a11ans" name="filles5a11ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="filles12a17ans">Filles de 12 à 17 ans:</label>
          <input type="number" id="filles12a17ans" name="filles12a17ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="femmes18a59ans">Femmes 18 à 59 ans:</label>
          <input type="number" id="femmes18a59ans" name="femmes18a59ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="femmes60plus">Femmes 60 ans et plus:</label>
          <input type="number" id="femmes60plus" name="femmes60plus" class="form-control" value="0">
        </div>

       
      </div>
      <div class="col-md-6">
      
      <div class="form-group">
          <label for="garcons0a4ans">Garçons de 0 à 4 ans:</label>
          <input type="number" id="garcons0a4ans" name="garcons0a4ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="garcons5a11ans">Garçons de 5 à 11 ans:</label>
          <input type="number" id="garcons5a11ans" name="garcons5a11ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="garcons12a17ans">Garçons de 12 à 17 ans:</label>
          <input type="number" id="garcons12a17ans" name="garcons12a17ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="hommes18a59ans">Hommes 18 à 59 ans:</label>
          <input type="number" id="hommes18a59ans" name="hommes18a59ans" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label for="hommes60plus">Hommes 60 ans et plus:</label>
          <input type="number" id="hommes60plus" name="hommes60plus" class="form-control" value="0">
        </div>

    </div>
    <input class="form-control" type="number" name="nbre_victimes" id="nbre_victimes" value="1" hidden>
    <label for="comment">Descriptions:</label>
    <textarea class="form-control" type="text" name="commentaires" id="commentaires" ></textarea>


                                                </br>
    <input class="btn btn-primary"  type="submit" name="addviolation" id="addviolation" value="Ajouter">
  </div>

  <hr>

  <div class="input-field">

<table class="table table-bordered table-sm" >
<thead>
  <tr>
      <th>Violations</th>
      <th>Nombre de victimes</th>
      <th>Commentaires</th>		                 
  </tr>
</thead>
<tbody id="mytable">

</tbody>
</table>                      
</div>

<div class="card-footer">
                  <!--<button type="submit"   name="terminer" class="btn btn-primary">Terminer</button>-->
                  <a href="form_listalertes.php?start=0" class="btn btn-sm btn-primary">
                      <i class="fas fa fa-plus-circle"></i> Terminer
                  </a>
                </div>
</form>

              <div>
                                           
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
    <strong>AlertBook 2023 <a href="https://unhcr.org">Cluster protection</a>.</strong> 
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
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>

<!-- Page specific script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock' } });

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
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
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

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

  })
  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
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
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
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

<script type="text/javascript">
  $(document).ready(function(){
        
    //Calculer nombre total des victimes
    $('#filles0a4ans, #filles5a11ans','#filles12a17ans','#filles18a59ans','#femmes60plus').on('input', function() {
        var filles0a4ans = $('#filles0a4ans').val();
        var filles5a11ans = $('#filles5a11ans').val();
        var filles12a17ans = $('#filles12a17ans').val();
        var femmes18a59ans = $('#femmes18a59ans').val();
        var femmes60plus = $('#femmes60plus').val();
        var result = filles0a4ans +filles5a11ans+filles12a17ans+filles18a59ans+femmes60plus;
        $('#nbre_victimes').val(result);
    });
    
    
    
    
    //addviolation
       
        $("#addviolation").on('click',function(event){

          var code_alerte=$('#codealerte').val();
          var code_violation=$('#codeviolation').val();
          var nbre_victimes=$('#nbre_victimes').val();
          var commentaires=$('#commentaires').val();

          var filles0a4ans=$('#filles0a4ans').val();
          var filles5a11ans=$('#filles5a11ans').val();
          var filles12a17ans=$('#filles12a17ans').val();
          var femmes18a59ans=$('#femmes18a59ans').val();
          var femmes60plus=$('#femmes60plus').val();
          
          var garcons0a4ans=$('#garcons0a4ans').val();
          var garcons5a11ans=$('#garcons5a11ans').val();
          var garcons12a17ans=$('#garcons12a17ans').val();
          var hommes18a59ans=$('#hommes18a59ans').val();
          var hommes60plus=$('#hommes60plus').val();
          //event.preventDefault();
          $.ajax({


                    type:"POST",
                    url:"action_createviolation.php",                    
                    data: {
                      codealerte:code_alerte,
                      codeviolation:code_violation,
                      nbre_victimes:nbre_victimes,
                      commentaires:commentaires,
                      filles0a4ans:filles0a4ans,
                      filles5a11ans:filles5a11ans,
                      filles12a17ans:filles12a17ans,
                      femmes18a59ans:femmes18a59ans,
                      femmes60plus:femmes60plus,

                      garcons0a4ans:garcons0a4ans,
                      garcons5a11ans:garcons5a11ans,
                      garcons12a17ans:garcons12a17ans,
                      hommes18a59ans:hommes18a59ans,
                      hommes60plus:hommes60plus
                    },
                    cache:false,
                    //dataType:"text",
                    success:function(dataResult){
                      var dataResult = JSON.parse(dataResult);
                        if(dataResult.statusCode==200)
                        {
                            $("#message").text("Violation ajoutée avec succès");
                            $("#success").show();
						                $('#success').html('Violation ajoutée avec succès !'); 
                        }
                        else if(dataResult.statusCode==201){
                          alert("Une erreur est survenue !");
                        }
                          
                  }
      })


        })

   
  });
</script>

<script>
	$.ajax({
		url: "action_viewviolations.php",
		type: "POST",
		cache: false,
		success: function(data){
			alert("Violation ajoutée avec succès");
			$('#mytable').html(data); 
		}
	});
</script>

<script>
$(document).ready(function() {
  $(".input").keyup(function() {
    var val1 = $(".value1").val();
    var val2 = $(".value2").val();
    $("#result").val(parseInt(val1) + parseInt(val2));
  });
});



function addinput(){ 
   var f1= Number(document.getElementById("filles0a4ans").value);
   var f2= Number(document.getElementById("filles5a11ans").value);
   var f3= Number(document.getElementById("filles12a17ans").value);
   var f4= Number(document.getElementById("femmes18a59ans").value);
   var f5= Number(document.getElementById("femmes60plus").value);

   var h1= Number(document.getElementById("garconss0a4ans").value);
   var h2= Number(document.getElementById("garcons5a11ans").value);
   var h3= Number(document.getElementById("garcons12a17ans").value);
   var h4= Number(document.getElementById("hommes18a59ans").value);
   var h5= Number(document.getElementById("hommes60plus").value);

   var result= Number(f1+f2+f3+f4+f5+h1+h2+h3+h4+h5);
   //var z= Number(x+y);
   document.getElementById("nbre_victimes").value = Number(result);     
 }



</script>







</body>
</html>

<?php 
require_once('Db.php');
$numalerte=$_GET['numalerte'];



$conn = getconnexion(); //Cette methode est definie dans Db.php
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


//Preparer la requete-insert
$statment=$conn->prepare
(
    "SELECT * FROM  alerte AS a
     LEFT JOIN province AS p ON a.pcodeprovince=p.pcodeprovince
     LEFT JOIN territoire AS t ON a.pcodeterritoire=t.pcodeterritoire
     LEFT JOIN chefferie AS c ON  a.pcodechefferie=c.pcodechefferie
     LEFT JOIN groupement AS g ON  a.pcodegroupement=g.pcodegroupement
     LEFT JOIN zonesante AS z ON a.pcodezonesante=z.pcodezonesante
     LEFT JOIN airesante AS r ON a.pcodeairesante=r.pcodeairesante 
     LEFT JOIN violationalerte AS va ON a.codealerte=va.code_alerte
     INNER JOIN violation AS v ON va.code_violation=v.CodeViolation            
     WHERE a.codealerte=?
     "
);

//$is_validee="Oui";
$statment->execute([$numalerte]);    
$alerte=$statment->fetch();





$filename=$numalerte."_alerte.pdf";

require __DIR__ . "/vendor/autoload.php";
use Dompdf\Dompdf;
use Dompdf\Options;

$html='<img src="LogoAlertBookSmall.jpg">';
$html.='<h1 style="color:green"> Test style</h1>';
$html.="Hello world <em>Benjamin</em>";


$options=new Options;
$options->setChroot(__DIR__);
$options->setIsRemoteEnabled(true);

$dompdf=new Dompdf($options);

$dompdf->loadHtmlFile("print_template.html");

$html=file_get_contents("print_template.html");

$html=str_replace("{{ numalerte }}",$alerte['codealerte'],$html);
$html=str_replace("{{ typeincident }}",$alerte['typeevement'],$html);
$html=str_replace("{{ datealerte }}",$alerte['dateevenement'],$html);
$html=str_replace("{{ lanceur }}",$alerte['lanceuralerte'],$html);
$html=str_replace("{{ sourceinfo }}",$alerte['sourceinfo'],$html);
$html=str_replace("{{ auteurpresume }}",$alerte['auteurpresume'],$html);
$html=str_replace("{{ descriptionfaits }}",$alerte['descriptionfaits'],$html);

$localisation=$alerte['village']."/".$alerte['nomzonesante']."/".$alerte['nomterritoire']."/".$alerte['nomprovince'];

$html=str_replace("{{ localisation }}",$localisation,$html);
$html=str_replace("{{ victimes }}",$alerte['victimes'],$html);
$html=str_replace("{{ recommandations }}",$alerte['recommandations'],$html);
$html=str_replace("{{ created_by }}",$alerte['created_by'],$html);
$html=str_replace("{{ validatedby }}",$alerte['validatedby'],$html);

$currentdate=new DateTime('now');
//$result = $currentdate->format('Y-m-d H:i:s');
$result = $currentdate->format('d/m/Y H:i:s');
$html=str_replace("{{ currentdate }}",$result,$html);
//

$dompdf->loadHtml($html);
$dompdf->render();

$dompdf->stream($filename,["Attachment"=>0]);




?>



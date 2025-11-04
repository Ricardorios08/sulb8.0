<?php


//include ("enca_pdf.php");


$pdf->Ln();

 $sql11="select * from detalle_hemo where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$hematies=number_format($result11->fields["hematies"], 0, ',', '.');
$hemoglobina=number_format($result11->fields["hemoglobina"], 2, ',', '.');
$reticulocitos=number_format($result11->fields["reticulocitos"], 2, ',', '.');

//$plaquetas=number_format($result11->fields["plaquetas"], 0, ',', '.');
$plaquetas=$result11->fields["plaquetas"];


$leucocitos=$result11->fields["leucocitos"];
/*
$hematies=$result11->fields["hematies"];
$hemoglobina=$result11->fields["hemoglobina"];
$reticulocitos=$result11->fields["reticulocitos"];
$plaquetas=$result11->fields["plaquetas"];

*/


$hematocrito=round($result11->fields["hematocrito"],0);


$mcv=number_format($result11->fields["mcv"],2);
$mch=number_format($result11->fields["mch"],2);
$mchc=number_format($result11->fields["mchc"],2);

$neutro_cayado=$result11->fields["neutro_cayado"];
$neutro_segmentado=$result11->fields["neutro_segmentado"];
$eosinofilos=$result11->fields["eosinofilos"];
$basofilos=$result11->fields["basofilos"];
$linfocitos=$result11->fields["linfocitos"];
$monocitos=$result11->fields["monocitos"];



$carac_plaquetas=$result11->fields["carac_plaquetas"];
$carac_leucocitos=$result11->fields["carac_leucocitos"];
$carac_hematies=$result11->fields["carac_hematies"];
$carac_hematies2=$result11->fields["carac_hematies2"];


$observaciones =$result11->fields["observaciones"];
$formula =strtoupper($result11->fields["formula"]);
$promielocitos =strtoupper($result11->fields["promielocitos"]);

$formula = "NO";


 $absoluto_neutro_cayado = $leucocitos * $neutro_cayado/100;
$absoluto_neutro_segmentado= $leucocitos * $neutro_segmentado/100;
 $absoluto_eosinofilos= $leucocitos * $eosinofilos/100;
$absoluto_basofilos= $leucocitos * $basofilos/100;
$absoluto_linfocitos= $leucocitos * $linfocitos/100;
$absoluto_monocitos= $leucocitos * $monocitos/100;

$total_leucocitos = $neutro_cayado + $neutro_segmentado + $eosinofilos + $basofilos + $linfocitos + $monocitos;
$total_absoluto_leucocitos = $absoluto_neutro_cayado + $absoluto_neutro_segmentado + $absoluto_eosinofilos + $absoluto_basofilos + $absoluto_linfocitos + $absoluto_monocitos;

$leucocitos=number_format($result11->fields["leucocitos"], 0, ',', '.');


if ($hematies == 0){$hematies = "--------";}
if ($hematocrito == 0){$hematocrito = "--------";}
if ($hemoglobina == 0){$hemoglobina = "--------";}
if ($leucocitos == 0){$leucocitos = "--------";}


INCLUDE ("practica.php");

  /////////////////////////////
  $pdf->Cell(35,7,"Hematocrito: ",0);  
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(17,7,$hematocrito,0);   
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->Cell(20,7,"%",0); 

  $pdf->Cell(35,7,"VR: Hombre: 42-52% / Mujer: 34-47%",0);  

$pdf->Ln(); 
  $pdf->Cell(35,7,"Hematíes: ",0);   
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(17,7,$hematies,0); 
 $pdf->SetFont('Arial','',$tamanio);
  $pdf->Cell(20,7," / mm³",0); 


$pdf->Ln(); //Esto hace un cambio de línea 
 

  $pdf->Cell(35,7,"Reticulocitos: ",0);   
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(17,7,$reticulocitos,0); 
  $pdf->SetFont('Arial','',$tamanio);
      $pdf->Cell(20,7," %",0); 


$pdf->Ln(); 


  /////////////////////////////
  $pdf->Cell(35,7,"Hemoglobina: ",0);   
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(17,7,$hemoglobina,0);  
  $pdf->SetFont('Arial','',$tamanio);
 $pdf->Cell(20,7,"gr % ",0); 


$pdf->Ln(); 

  $pdf->SetFont('Arial','',$tamanio);
   $pdf->Cell(35,7,"Leucocitos: ",0);
    $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(17,7,$leucocitos);  
 $pdf->SetFont('Arial','',$tamanio);
	$pdf->Cell(20,7," / mm³",0); 


$pdf->Ln(); 


if (($plaquetas == "0.00") or ($plaquetas == "")){
	
	$plaquetas = "NORMALES";}else{$plaquetas = $plaquetas." / mm³";}


  $pdf->Cell(35,7,"Plaquetas: ",0); 
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(17,7,$plaquetas,0);   
  $pdf->SetFont('Arial','',$tamanio);
   $pdf->Cell(20,7," ",0);

  $pdf->Cell(35,7,"VR: 130.000-400.000 por mm3",0);  

$pdf->Ln(); 
$pdf->Ln(); 




$pdf->Cell(25,7,"Eosinofilos: ",0);
      
  $pdf->SetFont('Arial','B',$tamanio);

  $eosinofilos = number_format($eosinofilos, 0, ',', '.');
   $pdf->Cell(30,7,$eosinofilos,0,0,'R');    
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");
  
  $pdf->Cell(35,7,"VR: 1-3%",0);  



  $pdf->Ln(); 
  
$pdf->Cell(25,7,"Basófilos: ",0);
  $pdf->SetFont('Arial','B',$tamanio);

 $basofilos = number_format($basofilos, 0, ',', '.');
   $pdf->Cell(30,7,$basofilos,0,0,'R');    
  
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");
    
  $pdf->Cell(35,7,"VR: 0-1%",0);


  $pdf->Ln(); 
 $pdf->Cell(25,7,"Neutrófilos en cayado: ",0);
$pdf->SetFont('Arial','B',$tamanio);

 $neutro_cayado = number_format($neutro_cayado, 0, ',', '.');
   $pdf->Cell(30,7,$neutro_cayado,0,0,'R');   

   
 $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");
   $pdf->Cell(35,7,"VR: 0-5%",0);

$pdf->Ln(); 

$pdf->Cell(25,7,"Neutrófilos segmentados: ",0);
  $pdf->SetFont('Arial','B',$tamanio);

 $neutro_segmentado = number_format($neutro_segmentado, 0, ',', '.');
   $pdf->Cell(30,7,$neutro_segmentado,0,0,'R');   

 
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");
     $pdf->Cell(35,7,"VR: 43-65%",0);



$pdf->Ln(); 
  
$pdf->Cell(25,7,"Linfocitos: ",0);
  $pdf->SetFont('Arial','B',$tamanio);

   $linfocitos = number_format($linfocitos, 0, ',', '.');
   $pdf->Cell(30,7,$linfocitos,0,0,'R');  


   
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");
    $pdf->Cell(35,7,"VR: 20-45%",0);


$pdf->Ln(); 
$pdf->Cell(40,7,"Monocitos: ",0);
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(15,7,number_format($monocitos,0),0,0,'R'); 
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");
  $pdf->Cell(35,7,"VR: 1-5%",0);
$pdf->Ln();


$pdf->Cell(40,7,"Celulas de Turk: ",0);
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(15,7,number_format($mcv,0),0,0,'R');  
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");

$pdf->Ln();
$pdf->Cell(40,7,"Promielocitos: ",0);
  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Cell(15,7,number_format($promielocitos,0),0,0,'R'); 
  $pdf->SetFont('Arial','',$tamanio);
  $pdf->SetX(70);
  $pdf->Cell(20,7,"%");

$pdf->Ln();
$pdf->Ln();

$pdf->Cell(35,7,"Serie Roja: ",0);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(60,7,$carac_plaquetas,0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Ln();

$pdf->Cell(35,7,"Neutrofilos: ",0);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(60,7,$carac_leucocitos,0); 
$pdf->SetFont('Arial','',$tamanio);
 
$pdf->Ln();



$pdf->Cell(35,7,"Linfocitos: ",0);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(60,7,$carac_hematies,0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Ln();




$pdf->Cell(35,7,"Observaciones:",0);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(60,7,$observaciones,0); 
$pdf->SetFont('Arial','',$tamanio);
 


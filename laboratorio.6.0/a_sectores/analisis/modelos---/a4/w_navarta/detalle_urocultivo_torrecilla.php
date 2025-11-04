<?php 
//$pdf->AddPage();

$pdf->Ln();

$sql11="select * from detalle_urocultivo where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$muestra=$result11->fields["muestra"];
$color=$result11->fields["color"];
$aspecto=$result11->fields["aspecto"];
$sedimento=$result11->fields["sedimento"];
$reaccion=$result11->fields["reaccion"];

$en_fresco=$result11->fields["en_fresco"];
$en_fresco1=$result11->fields["en_fresco1"];
$gramm=$result11->fields["gramm"];
$cultivo=$result11->fields["cultivo"];
$recuento=$result11->fields["recuento"];

$sensible1=$result11->fields["sensible1"];
$sensible2=$result11->fields["sensible2"];
$sensible3=$result11->fields["sensible3"];
$sensible4=$result11->fields["sensible4"];
$sensible5=$result11->fields["sensible5"];
$sensible6=$result11->fields["sensible6"];

$med_sensible1=$result11->fields["med_sensible1"];
$med_sensible2=$result11->fields["med_sensible2"];
$med_sensible3=$result11->fields["med_sensible3"];
$med_sensible4=$result11->fields["med_sensible4"];
$med_sensible5=$result11->fields["med_sensible5"];
$med_sensible6=$result11->fields["med_sensible6"];

$resistente1=$result11->fields["resistente1"];
$resistente2=$result11->fields["resistente2"];
$resistente3=$result11->fields["resistente3"];
$resistente4=$result11->fields["resistente4"];
$resistente5=$result11->fields["resistente5"];
$resistente6=$result11->fields["resistente6"];
$observaciones=$result11->fields["observaciones"];
$potencia=$result11->fields["potencia"];

$giemsa=$result11->fields["giemsa"];
$nielsen=$result11->fields["nielsen"];
$fontana=$result11->fields["fontana"];


 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=strtoupper($result11->fields["practica"]);
$unidad=$result11->fields["unidad"];


$pdf->SetFont('Arial','BIU',10);
$pdf->Cell(40,5,'UROCULTIVO');
$pdf->SetFont('Arial','',9);
$pdf->ln();


 $pdf->SetFont('Arial','U',$tamanio);
$pdf->Cell(50,5,"Muestra y obtención:",0); 
  $pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(50,5,$muestra,0);  


$pdf->ln();


 /*
 
 $pdf->SetFont('Arial','U',$tamanio);
 $pdf->Cell(20,5,"Color: ",0);     
  $pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(30,5,$color,0);
 $pdf->SetFont('Arial','',$tamanio);


  
$pdf->Cell(20,5,"Aspecto:",0); 
  $pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(30,5,$aspecto,0);  
 $pdf->SetFont('Arial','U',$tamanio);
$pdf->Cell(20,5,"Sedimento:",0); 
  $pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(30,5,$sedimento,0); 
 $pdf->SetFont('Arial','U',$tamanio);
$pdf->Cell(20,5,"Reaccion:",0);  
  $pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(30,5,$reaccion,0); 
 $pdf->SetFont('Arial','U',$tamanio);
$pdf->ln();

*/
$pdf->ln();
$pdf->Cell(50,5,"Examen en Fresco:",0);  
$pdf->ln();

 

  $pdf->SetFont('Arial','B',$tamanio);
  $pdf->Write(5,$en_fresco);
//$pdf->Cell(150,5,$en_fresco,0);  
 $pdf->SetFont('Arial','U',$tamanio);





$pdf->ln();
  $pdf->SetFont('Arial','B',$tamanio);
//$pdf->Cell(150,5,$en_fresco1,0);
 $pdf->Write(5,$en_fresco1);
 $pdf->SetFont('Arial','U',$tamanio);


$pdf->ln();


$pdf->Cell(70,5,"Coloración de Gramm-Nicolle:",0);  
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(150,5,$gramm,0);  
$pdf->SetFont('Arial','U',$tamanio);
$pdf->ln();

$pdf->Cell(70,5,"Coloración de GIEMSA:",0);  
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(150,5,$giemsa,0);  
$pdf->SetFont('Arial','U',$tamanio);
$pdf->ln();

$pdf->Cell(70,5,"Coloración de ZIEHEL-NIELSEN:",0);  
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(150,5,$nielsen,0);  
$pdf->SetFont('Arial','U',$tamanio);
$pdf->ln();

$pdf->Cell(70,5,"Coloración de FONTANA:",0);  
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(150,5,$fontana,0);  
$pdf->SetFont('Arial','U',$tamanio);
$pdf->ln();


 

$pdf->Cell(70,5,"Recuento de Colonias",0);  
  $pdf->SetFont('Arial','B',$tamanio);
//$pdf->Cell(4,5,$recuento,0); 
//$pdf->SetFont('Arial','B',6);
 $pdf->Cell(15,5,$potencia,0); 
 $pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(70,5,"U.F.C / ml.",0); 


$pdf->ln();
$pdf->Cell(70,5,"Cultivo",0);  
  $pdf->SetFont('Arial','B',$tamanio);


 $pdf->Write(5,$cultivo);
 $pdf->SetFont('Arial','U',$tamanio);


$pdf->ln();
$pdf->ln();
$pdf->SetFont('Arial','U',$tamanio);
$pdf->Cell(40,5,'Antibiograma');
$pdf->SetFont('Arial','',10);
$pdf->ln();



$pdf->Cell(70,5,"Sensible a:",0);  
//$pdf->Cell(70,5,"Medianamente sensible a:",0);  
//$pdf->Cell(70,5,"Resistente a:",0);  
 

   $pdf->SetFont('Arial','B',$tamanio);

 $sensible1;
$pdf->ln();
$pdf->Cell(70,5,$sensible1,0); 

$pdf->Cell(70,5,$med_sensible1,0); 
$pdf->Cell(70,5,$resistente1,0); 
$pdf->ln();

$pdf->Cell(70,5,$sensible2,0); 
$pdf->Cell(70,5,$med_sensible2,0); 
$pdf->Cell(70,5,$resistente2,0); 
$pdf->ln();

$pdf->Cell(70,5,$sensible3,0); 
$pdf->Cell(70,5,$med_sensible3,0); 
$pdf->Cell(70,5,$resistente3,0); 
$pdf->ln();
 
$pdf->Cell(70,5,$sensible4,0); 
$pdf->Cell(70,5,$med_sensible4,0); 
$pdf->Cell(70,5,$resistente4,0); 
$pdf->ln();

$pdf->Cell(70,5,$sensible5,0); 
$pdf->Cell(70,5,$med_sensible5,0); 
$pdf->Cell(70,5,$resistente5,0); 
$pdf->ln();

$pdf->Cell(70,5,$sensible6,0); 
$pdf->Cell(70,5,$med_sensible6,0); 
$pdf->Cell(70,5,$resistente6,0); 
$pdf->ln();


 $pdf->SetFont('Arial','',$tamanio);

$pdf->Cell(20,6,"Nota:",0);
  $pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(150,6,$observaciones,0);
$pdf->SetFont('Arial','',10);z
?>
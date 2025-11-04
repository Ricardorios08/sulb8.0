<?php 
//$pdf->AddPage();

$pdf->Ln();

  $sql11="select * from detalle_iono where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$natremia=strtoupper($result11->fields["natremia"]);
$kalemia=strtoupper($result11->fields["kalemia"]);
$cloremia =strtoupper($result11->fields["cloremia"]);



  $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=strtoupper($result11->fields["practica"]);
$metodo=strtoupper($result11->fields["metodo"]);
$unidad=$result11->fields["unidad"];


$tamanio = 11;
$pdf->SetFont('Arial','BI',$tamanio);
$pdf->Cell(40,10,$nombre_practica);
$tamanio = 10;
$pdf->SetFont('Arial','B',$tamanio);
$pdf->ln();


$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(45,5,"SODIO:",0);  
$pdf->SetFont($letra,'','8');
$pdf->SetX(130);
$pdf->Cell(50,5,"Método Potenciometría Directa c/ISE.");
$pdf->ln();
$pdf->SetFont($letra,'','10');
$pdf->Cell(30,5,"Resultado: ",0); 
$pdf->SetFont($letra,'B','10');
$pdf->Cell(10,5,$natremia,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(10,5,"mmol/l.",0);  
$pdf->ln();
$pdf->SetFont($letra,'','9');

$pdf->Cell(60,5,"V.R:  de 135 a 145 mmol/l.",0);
$pdf->ln();
$pdf->ln();


$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(45,5,"POTASIO:",0);  
$pdf->SetFont($letra,'','8');
$pdf->SetX(130);
$pdf->Cell(50,5,"Método Potenciometría Directa c/ISE.");
$pdf->ln();
$pdf->SetFont($letra,'','10');
$pdf->Cell(30,5,"Resultado: ",0); 
$pdf->SetFont($letra,'B','10');
$pdf->Cell(10,5,$kalemia,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(10,5,"mmol/l.",0);  
$pdf->ln();
$pdf->SetFont($letra,'','9');
$pdf->Cell(60,5,"V.R:  de 3.5 a 5.0 mmol/l.",0);
$pdf->ln();
$pdf->ln();





$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(45,5,"CLORO:",0);  
$pdf->SetFont($letra,'','8');
$pdf->SetX(130);
$pdf->Cell(50,5,"Método Potenciometría Directa c/ISE.");
$pdf->ln();
$pdf->SetFont($letra,'','10');
$pdf->Cell(30,5,"Resultado: ",0); 
$pdf->SetFont($letra,'B','10');
$pdf->Cell(10,5,$cloremia,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(10,5,"mmol/l.",0);  
$pdf->ln();
$pdf->SetFont($letra,'','9');
$pdf->Cell(60,5,"V.R:  de 98 a 110 mmol.",0); 
$pdf->ln();
$pdf->ln();







?>
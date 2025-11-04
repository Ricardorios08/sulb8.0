<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_iono_urinario where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$resultado=strtoupper($result11->fields["resultado"]);
$sodio=strtoupper($result11->fields["sodio"]);
$potasio=strtoupper($result11->fields["potasio"]);
$cloro=strtoupper($result11->fields["cloro"]);
$observaciones =strtoupper($result11->fields["observaciones"]);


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
$pdf->Cell(80,5,"Diurésis remitida al laboratorio:",0);  
$pdf->SetFont($letra,'','8');


$pdf->ln();
$pdf->SetFont($letra,'','10');
$pdf->Cell(30,5,"Resultado: ",0); 
$pdf->SetFont($letra,'B','10');
$pdf->Cell(10,5,$resultado,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->SetFont($letra,'','9');
if ($resultado == 0){
	$unidad = "lts.";
$pdf->Cell(10,5,$unidad,0);
}else
{
$unidad = "lts./24 hs.";
		
$pdf->Cell(10,5,$unidad,0);
}

$pdf->ln();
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
$pdf->Cell(10,5,$sodio,0);
$pdf->SetFont($letra,'',$tamanio);


$pdf->SetFont($letra,'','9');

if ($resultado == 0){
$pdf->Cell(10,5,'mmol/l',0);
$pdf->Ln(); 
$pdf->Cell(10,5,'',0);
$pdf->Ln(); 
$pdf->ln();
}else{
$pdf->Cell(10,5,'mmol/en orina 24 hs',0);
$pdf->Ln(); 
$pdf->Cell(10,5,'V.d R: 30 a 300 mmol/en orina de 24 hs',0);
$pdf->Ln(); 
$pdf->ln();
}


$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(45,5,"POTASIO:",0);  
$pdf->SetFont($letra,'','8');
$pdf->SetX(130);
$pdf->Cell(50,5,"Método Potenciometría Directa c/ISE.");
$pdf->ln();
$pdf->SetFont($letra,'','10');
$pdf->Cell(30,5,"Resultado: ",0); 
$pdf->SetFont($letra,'B','10');
$pdf->Cell(10,5,$potasio,0);
$pdf->SetFont($letra,'',$tamanio);

$pdf->SetFont($letra,'','9');
if ($resultado == 0){
$pdf->Cell(10,5,'mmol/l',0);
$pdf->Ln(); 
$pdf->Cell(10,5,'',0);
$pdf->Ln(); 
$pdf->ln();
}else{
$pdf->Cell(10,5,'mmol/en orina 24 hs.',0);
$pdf->Ln(); 
$pdf->Cell(10,5,'V.d R: 25 a 125 mmol/en orina de 24 hs',0);
$pdf->Ln(); 
$pdf->ln();
}


$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(45,5,"CLORO:",0);  
$pdf->SetFont($letra,'','8');
$pdf->SetX(130);
$pdf->Cell(50,5,"Método Potenciometría Directa c/ISE.");
$pdf->ln();
$pdf->SetFont($letra,'','10');
$pdf->Cell(30,5,"Resultado: ",0); 
$pdf->SetFont($letra,'B','10');
$pdf->Cell(10,5,$cloro,0);
$pdf->SetFont($letra,'',$tamanio);

$pdf->SetFont($letra,'','9');
if ($resultado == 0){
$pdf->Cell(10,5,'mmol/l',0);
$pdf->Ln(); 
$pdf->Cell(10,5,'',0);
$pdf->Ln(); 
$pdf->ln();
}else{
$pdf->Cell(10,5,'mmol/en orina 24 hs.',0);
$pdf->Ln(); 
$pdf->Cell(10,5,'V.d R: 110 a 250 mmol/en orina de 24 hs',0);
$pdf->Ln(); 
$pdf->ln();
}



  


 
?>
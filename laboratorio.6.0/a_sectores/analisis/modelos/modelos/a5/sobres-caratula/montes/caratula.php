<?php

$pdf->AddPage();


$v = "blanco.jpg";
$pdf->SetY(20);
$pdf->Image('../'.$v,10,2,220);

$v = "montes.jpg";
$pdf->SetY(21);

  $pdf->Image('../'.$v,8,17,60);



$pdf->SetFont($letra,'B',16);
$pdf->SetY(20);
$pdf->SetX(40);
$pdf->Cell(190,6,'LABORATORIO DE ANALISIS CLINICOS',0,1,'C');

$pdf->SetX(40);
$pdf->Cell(190,10,"Dr. Allendes Nicolás - Dr. Mario Casé",0,1,'C');

//$pdf->Cell(190,10,'FLORIDA SALUD',0,1,'C');
$pdf->SetFont('Arial','',9);
$pdf->SetX(40);
$pdf->Cell(190,5,"MONTECASEROS 1447 - CIUDAD - MENDOZA",0,1,'C');
$pdf->SetX(40);
$pdf->Cell(190,5,"TEL: (0261) 420-3139",0,1,'C');


$pdf->SetY(40);
$pdf->SetFont($letra,'B',14);

 
 

$nombre = substr($nombre,0,22);

$nombre_medico = substr($nombre_medico,0,22);


$pdf->Ln();
$pdf->Ln();
$pdf->Ln();
$pdf->Ln();
$pdf->Ln();

 $pdf->line(10,64,200,64);

$pdf->SetFont('Courier','B',12);
//Table with 20 rows and 4 columns
$pdf->SetWidths(array(30,90,30,90));

srand(microtime()*1000000);
$pdf->Row(array('Paciente: ',$nombre_completo1,"Doctor: ",$nombre_medico));
$pdf->Row(array('Fecha: ',$fecha_mostrar,"Protocolo: ",$cod_grabacion));
$pdf->Row(array('O. Social: ',$nombre_os,"Afiliado: ",$nro_afiliado));

 $pdf->line(10,82,200,82);

$pdf->Ln();
$pdf->Ln();

 $pdf->SetFont('Arial','',9);
/*
$pdf->Cell(100,5,"* CLINICA MONTES");
$pdf->SetFont('Arial','',9);
$pdf->Ln();
$pdf->Cell(100,5,"Montecaseros 1447 - Ciudad - Mendoza");
$pdf->Ln();
$pdf->Cell(100,5,"Tel: (0261) 420-3139");
*/


$pdf->Cell(100,5,"");
$pdf->SetFont('Arial','',9);
$pdf->Ln();
$pdf->Cell(100,5,"");





 $pdf->Ln();
 $pdf->Ln();

 $pdf->Cell(190,5,"- ANALISIS CLINICOS DE ALTA COMPLEJIDAD",0,1,'C');

$pdf->Cell(190,5,"- ENDOCRINOLOGIA",0,1,'C');

$pdf->Cell(190,5,"- BACTERIOLOGIA",0,1,'C');

$pdf->Cell(190,5,"- INMUNOLOGIA",0,1,'C');

$v = "blanco.jpg";
$pdf->SetY(140);
 $pdf->Image('../logos/'.$v,60,160,80);



//$pdf->Cell(190,5,"www.bioquimicosmendoza.com.ar",0,1,'C');
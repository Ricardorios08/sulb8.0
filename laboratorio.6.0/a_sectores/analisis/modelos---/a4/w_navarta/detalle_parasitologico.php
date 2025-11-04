<?php

//$pdf->AddPage();
//include ("enca_pdf.php");

$pdf->Ln();
$pdf->Ln();


 $sql11="select * from detalle_fecal where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$metodo_macro=strtoupper($result11->fields["metodo_macro"]);
$macroscopico=strtoupper($result11->fields["macroscopico"]);
$metodo_micro=strtoupper($result11->fields["metodo_micro"]);
$microscopico=strtoupper($result11->fields["microscopico"]);
$observaciones_fecal=strtoupper($result11->fields["observaciones"]);


include ("practica.php");
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(50,5,"EXAMEN MACROSCOPICO",0);  
$pdf->ln();
//$pdf->Cell(40,5,"METODO: ",0); 
//$pdf->SetFont($letra,'B',$tamanio);
//$pdf->Cell(40,5,$metodo_macro,0); 
//$pdf->SetFont($letra,'',$tamanio);
//$pdf->ln();

$pdf->SetX(60);
$pdf->Cell(90,5,"",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(90,5,$macroscopico,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->ln();

$pdf->ln();

$pdf->Cell(50,5,"EXAMEN MICROSCOPICO",0);
 
$pdf->Cell(40,5,"Metodo de Charles y Barthelemy: ",0);     
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(90,5,$metodo_micro,0); 
$pdf->SetFont($letra,'',$tamanio);


$pdf->ln();

$pdf->SetX(60);

$pdf->Cell(50,5,"",0);  
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(50,5,$microscopico,0); 

$pdf->ln();
$pdf->ln();

$pdf->Cell(50,5,"OBSERVACIONES",0);
$pdf->Cell(60,5,$observaciones_fecal,0);     
$pdf->ln();




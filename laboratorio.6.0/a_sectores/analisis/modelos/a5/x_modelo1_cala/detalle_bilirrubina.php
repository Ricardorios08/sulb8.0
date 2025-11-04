<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_bilirrubina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$total=utf8_decode(strtoupper($result11->fields["total"]));
$directa=utf8_decode(strtoupper($result11->fields["directa"]));

$indirecta=utf8_decode(strtoupper($result11->fields["indirecta"]));



$observaciones =utf8_decode(strtoupper($result11->fields["observaciones"]));



include ("practica.php");



if ($directa > 0){
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(30,5,"DIRECTA",0);     
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$directa,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(15,5,"mg/l",0);
$pdf->SetFont($letra,'',9);
 $pdf->Cell(60,5,"V.R. Hasta 2.00  mg/l",0); 
$pdf->Ln(); 
}


if ($indirecta > 0){
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(30,5,"INDIRECTA",0);     
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$indirecta,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(15,5,"mg/l ",0);

 $pdf->Cell(60,5,"V.R. Hasta 8.00  mg/l",0); 
 $pdf->Ln(); 
}


if ($total > 0){
	$pdf->Ln();
	$pdf->SetX(30);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(30,5,"TOTAL",0);     
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$total,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(15,5,"mg/l",0);
$pdf->SetFont($letra,'',9);
 $pdf->Cell(60,5,"V.R. Hasta 10.00 mg/l",0); 
$pdf->Ln(); 
}



?>
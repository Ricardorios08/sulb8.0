<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_aglutininas where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$salino=utf8_decode(strtoupper($result11->fields["salino"]));
$albuminoso=utf8_decode(strtoupper($result11->fields["albuminoso"]));


$observaciones =utf8_decode(strtoupper($result11->fields["observaciones"]));


 

include ("practica.php");

$pdf->SetX(30);
$pdf->SetFont($letra,'BIU',10);
$pdf->Cell(40,10,'DETERMINACION DE TIT. DE AGLUTINAS ANTI Rh');
$pdf->ln();

$pdf->SetFont($letra,'',10);
$pdf->ln();

$pdf->ln();
$pdf->ln();
$pdf->SetX(30);
$pdf->Cell(50,5,"MEDIO SALINO......:",0);     
$pdf->Cell(50,5,$salino,0);  
$pdf->ln();
$pdf->ln();
$pdf->ln();
$pdf->SetX(30);
$pdf->Cell(50,5,"MEDIO ALBUMINOSO......:",0);     
$pdf->Cell(50,5,$salino,0);  


?>
<?php 

 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);



$nombre_practica=utf8_decode(strtoupper($result11->fields["practica"]));
$unidad=utf8_decode($result11->fields["unidad"]);
$metodo=utf8_decode($result11->fields["metodo"]);

$tamanio = 11;
$pdf->SetX(30);
$pdf->SetFont($letra,'BI',$tamanio);
$pdf->Cell(40,10,$nombre_practica);
$tamanio = 9;
$pdf->SetFont($letra,'B',$tamanio);
$pdf->ln();

$pdf->SetX(30);
?>
<?php 

 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=strtoupper($result11->fields["practica"]);
$metodo=strtoupper($result11->fields["metodo"]);
$unidad=$result11->fields["unidad"];

$pdf->SetX(30);
$tamanio = 11;
$pdf->SetFont('Arial','BI',$tamanio);
$pdf->Cell(40,10,$nombre_practica);

$tamanio = 9;
$pdf->SetFont('Arial','',$tamanio);
$pdf->SetX(100);

$pdf->ln();
$pdf->SetX(30);
$pdf->Cell(40,10,'Metodo: '.$metodo);

$contador = $contador + 1;
$pdf->ln();
$pdf->ln();
?>
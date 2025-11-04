<?php 
//$pdf->AddPage();
$tamanio = 10;
$pdf->Ln();

$sql11="select * from detalle_antibiograma where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$sensible1=utf8_decode($result11->fields["sensible1"]);
$sensible2=utf8_decode($result11->fields["sensible2"]);
$sensible3=utf8_decode($result11->fields["sensible3"]);
$sensible4=utf8_decode($result11->fields["sensible4"]);
$sensible5=utf8_decode($result11->fields["sensible5"]);
$sensible6=utf8_decode($result11->fields["sensible6"]);

$med_sensible1=utf8_decode($result11->fields["med_sensible1"]);
$med_sensible2=utf8_decode($result11->fields["med_sensible2"]);
$med_sensible3=utf8_decode($result11->fields["med_sensible3"]);
$med_sensible4=utf8_decode($result11->fields["med_sensible4"]);
$med_sensible5=utf8_decode($result11->fields["med_sensible5"]);
$med_sensible6=utf8_decode($result11->fields["med_sensible6"]);

$resistente1=utf8_decode($result11->fields["resistente1"]);
$resistente2=utf8_decode($result11->fields["resistente2"]);
$resistente3=utf8_decode($result11->fields["resistente3"]);
$resistente4=utf8_decode($result11->fields["resistente4"]);
$resistente5=utf8_decode($result11->fields["resistente5"]);
$resistente6=utf8_decode($result11->fields["resistente6"]);
$observaciones=utf8_decode($result11->fields["observaciones"]);
$potencia=utf8_decode($result11->fields["potencia"]);

 
include ("practica.php");


 $pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(70,5,"Sensible a:",0);  
$pdf->Cell(70,5,"Medianamente sensible a:",0);  
$pdf->Cell(70,5,"Resistente a:",0);  
 

   $pdf->SetFont('Arial','B',$tamanio);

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
$pdf->SetFont('Arial','',10);
?>
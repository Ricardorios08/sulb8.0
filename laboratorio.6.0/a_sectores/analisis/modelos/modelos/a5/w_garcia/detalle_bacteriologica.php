<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_bacteriologico where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$muestra=$result11->fields["muestra"];
$color=$result11->fields["color"];
$aspecto=$result11->fields["aspecto"];
$obs_micro=$result11->fields["obs_micro"];
$nicolle=$result11->fields["nicolle"];
$cultivo=$result11->fields["cultivo"];
$observaciones =$result11->fields["observaciones"];


include ("practica.php");
 


$pdf->ln();
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(60,5,"Muestra y obtención: ",0); 
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(50,5,$muestra,0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->ln();

$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(60,5,"Color: ",0); 
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(50,5,$color,0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->ln();

$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(60,5,"Aspecto: ",0); 
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(50,5,$aspecto,0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->ln();



$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(60,5,"Observacion microscópica en fresco",0); 

$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(50,5,$obs_micro,0); 


$pdf->SetFont('Arial','',$tamanio);
$pdf->ln();
$pdf->Cell(60,5,"Con coloracion de Gramm:",0);  

$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(60,5,$nicolle,0);

$pdf->SetFont('Arial','',$tamanio);
$pdf->Ln();
$pdf->ln();
$pdf->Cell(60,5,"Cultivo e identificacion microbiana",0);  

$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(150,5,$nicolle,0);  


$pdf->Ln();
$pdf->ln();
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(60,6,"Observaciones",0);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(60,6,$observaciones,0); 
?>
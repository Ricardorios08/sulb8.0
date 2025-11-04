<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_clearence where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$creatinemia=utf8_decode(strtoupper($result11->fields["creatinemia"]));
$creatinuria=utf8_decode(strtoupper($result11->fields["creatinuria"]));

$diuresis=utf8_decode(strtoupper($result11->fields["diuresis"]));
$sup_corporal=utf8_decode(strtoupper($result11->fields["sup_corporal"]));

$clearence=utf8_decode(strtoupper($result11->fields["clearence"]));


$observaciones =utf8_decode(strtoupper($result11->fields["observaciones"]));


list($precio_entero,$precio_decimal) = explode(".",$creatinuria);
$creatinuria = $precio_entero.",".$precio_decimal;

list($precio_entero,$precio_decimal) = explode(".",$creatinemia);
$creatinemia = $precio_entero.",".$precio_decimal;

list($precio_entero,$precio_decimal) = explode(".",$diuresis);
$diuresis = $precio_entero.",".$precio_decimal;

list($precio_entero,$precio_decimal) = explode(".",$sup_corporal);
$sup_corporal = $precio_entero.",".$precio_decimal;

 include ("practica.php");

$tamanio = 9;



$pdf->SetX(30);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,"Creatinemia:",0);  
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$creatinemia,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,"mg/l",0);  
$pdf->ln();
$pdf->SetX(30);

$pdf->SetX(50);
$pdf->Cell(50,5,"Adulto Hombre: 7 a 14 mg/l",0); 
$pdf->ln();

$pdf->SetX(50);
$pdf->Cell(50,5,"Adulto Mujer: 6 a 11 mg/l",0); 
$pdf->ln();
$pdf->SetX(50);
$pdf->Cell(50,5,"Niños: 3 a 7 mg/l",0);  

 
$pdf->ln();
$pdf->ln();

$pdf->SetX(30);
$pdf->Cell(20,5,"Creatinuria:",0);  
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,5,$creatinuria,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,"mg/24 hs.",0);  
$pdf->ln();
$pdf->SetX(50);
$pdf->Cell(50,5,"VR: Hombres: 1000 a 1800 mg/24 hs",0);  
 $pdf->ln();
$pdf->SetX(50);
$pdf->Cell(50,5,"VR: Mujeres: 800 a 1600 mg/24 hs",0);  


$pdf->ln();
$pdf->ln();
$pdf->SetX(30);
$pdf->Cell(20,5,"Diuresis:",0);  
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,5,$diuresis,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,"lts.",0);  
$pdf->ln();

if ($sup_corporal > 0){
	$pdf->SetX(30);
$pdf->Cell(50,5,"Superfice corporal corregida:",0);  
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(15,5,$sup_corporal,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(50,5,"'m²",0);  
$pdf->ln();
$pdf->ln();
}


$pdf->SetX(30);
$pdf->Cell(40,5,"Clearence de creatininia",0);  
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$clearence,0);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,"ml/min por 1.73 m²",0);  
$pdf->ln();
$pdf->SetX(50);
$pdf->Cell(50,5,"V. de Ref: Hombre: 94.00 a 140.00 ml/min por 173 m²",0);
$pdf->ln();
$pdf->SetX(50);
$pdf->Cell(50,5,"V. de Ref: Mujer: 72.00 a 110.00 ml/min por 173 m²",0);

 
$pdf->ln();
$pdf->ln();
?>
<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_antigeno where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$enzima=strtoupper($result11->fields["enzima"]);
$elisa=strtoupper($result11->fields["elisa"]);
$razon_porcentual=strtoupper($result11->fields["razon_porcentual"]);
$observaciones =strtoupper($result11->fields["observaciones"]);



 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=strtoupper($result11->fields["practica"]);
$unidad=$result11->fields["unidad"];

if ($enzima > 0){
$pdf->SetFont('Arial','BIU',10);
$pdf->Cell(40,10,'ANTIGENO PROSTATICO ESPECIFICO');
$pdf->SetFont('Arial','',10);
$pdf->ln();


$pdf->Cell(50,3,"Met. Enzimainmunoensayo",0);   

 
$pdf->ln();
$pdf->Cell(50,5,"Resultado: ",0);     

$pdf->SetFont('Arial','B',10);
$pdf->Cell(50,5,$enzima." bg/ml",0);  
$pdf->ln();
$pdf->SetFont('Arial','',10);

$pdf->Cell(40,10,'VR: Hasta 4.00 ng/ml');
$pdf->ln();
}



if ($elisa > 0){

$pdf->SetFont('Arial','BIU',10);
$pdf->Cell(40,10,'ANTIGENO PROSTATICO ESPECIFICO LIBRE. (Met. Elisa)');
$pdf->SetFont('Arial','',10);
$pdf->ln();

   

$pdf->Cell(50,5,"Resultado",0);     
$pdf->Cell(50,5,$elisa,0);  
$pdf->Cell(50,5,"ng/ml",0);  
$pdf->ln();

$pdf->Cell(50,5,"Razón Porcentual:",0);     
$pdf->Cell(50,5,$razon_porcentual,0);  
$pdf->Cell(50,5,"ng/ml",0);  

//////
$pdf->ln();

$pdf->SetFont('Arial','',9);
//Table with 20 rows and 4 columns
$pdf->SetWidths(array(46,46,46,46));
//$pdf->SetWidths(array(46,46,46,46));
srand(microtime()*1000000);
$pdf->Row(array('Valor referenciales',$referencia1,$referencia2,$referencia3));

$pdf->Row(array('Con PSA TOTAL: 3-4 ng/ml',$referencia1,'Con PSA TOTAL: 4.1-10.0 ng/ml',$referencia3));
$pdf->Row(array('Razón Valor de Corte:',$referencia1,'Razón Valor de Corte:',$referencia3));
$pdf->Row(array('Inferior al 10% del PSA TOTAL',$referencia1,'Inferior al 26% del PSA TOTAL',$referencia3));

}

/////////////////////////////

$pdf->Ln();
 
$pdf->Cell(50,6,"OBSERVACIONES",0);
$pdf->Cell(60,6,$observaciones,0); 
?>
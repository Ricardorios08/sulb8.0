<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_antigeno where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$enzima=utf8_decode(strtoupper($result11->fields["enzima"]));
$elisa=utf8_decode(strtoupper($result11->fields["elisa"]));
$razon_porcentual=utf8_decode(strtoupper($result11->fields["razon_porcentual"]));
$observaciones =utf8_decode(strtoupper($result11->fields["observaciones"]));



 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=utf8_decode(strtoupper($result11->fields["practica"]));
$unidad=utf8_decode($result11->fields["unidad"]);


$columna2 = "";

 
$pdf->SetX(30);

$pdf->SetFont($letra,'BI',11);
$pdf->Cell(100,5,"ANTIGENO PROSTATICO ESPECIFICO TOTAL",0);     

$pdf->SetX(130);
$pdf->SetFont($letra,'',9);
$pdf->Cell(60,5,"Método: Quimioluminiscencia",0);     
$pdf->Ln(); 
$pdf->Ln(); 

$pdf->SetX(30);
$pdf->SetFont($letra,'',10);
$pdf->Cell(30,5,"Resultado: ");
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$enzima,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(10,5,"ng/ml ",0);
$pdf->Ln(); 


$pdf->SetFont($letra,'',9);
//Table with 20 rows and 4 columns
$pdf->SetWidths(array(35,30, 30));
//$pdf->SetWidths(array(46,46,46,46));
srand(microtime()*1000000);


$columna1 = "40 a 49 años:";
$desde = "0.02";
$hasta = 2.50;
$unidad = "ng/ml";
$pdf->SetX(30);
$pdf->Row(array("V.R: ".$columna1, $desde." ".$hasta." ".$unidad ,  $columna2));



$columna1 = "50 a 59 años:";
$desde = "Hasta ";
$hasta = 3.90;
$unidad = "ng/ml";
$pdf->SetX(30);
$pdf->Row(array("        ".$columna1, $desde." ".$hasta." ".$unidad ,  $columna2));

$columna1 = "60 a 69 años";
$desde = "Hasta ";
$hasta = 4.90;
$unidad = "ng/ml";
$pdf->SetX(30);
$pdf->Row(array("        ".$columna1, $desde." ".$hasta." ".$unidad ,  $columna2));

$columna1 = "70 a 79 años:";
$desde = "Hasta ";
$hasta = 7.70;
$unidad = "ng/ml";
$pdf->SetX(30);
$pdf->Row(array("        ".$columna1, $desde." ".$hasta." ".$unidad ,  $columna2));

////////////
$pdf->Ln(); 
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->SetFont($letra,'BI',11);
$pdf->Cell(100,5,"ANTIGENO PROSTATICO ESPECIFICO LIBRE",0); 
$pdf->SetX(130);
$pdf->SetFont($letra,'',9);
$pdf->Cell(60,5,"Método: Quimioluminiscencia",0);     
$pdf->Ln(); 
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->SetFont($letra,'',10);
$pdf->Cell(30,5,"Resultado: ");
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$elisa,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(10,5,"ng/ml ",0);
$pdf->Ln(); 

$pdf->Ln(); 
$pdf->SetX(90);
$pdf->Cell(10,5,"Para un PSA total entre 0 y 4 ng/ml",0);
$pdf->Ln(); 
$pdf->SetX(90);
$pdf->Cell(10,5,"Mayor o igual al 10% del PSA total.",0);

$pdf->Ln(); 
$pdf->Ln(); 
$pdf->SetX(90);
$pdf->Cell(10,5,"Para un PSA total entre 4 y 10 ng/ml",0);
$pdf->Ln(); 
$pdf->SetX(90);
$pdf->Cell(10,5,"Mayor o igual al 26% del PSA total.",0);


$desde =" Hasta:";
$hasta = 0.50;
$unidad = "ng/ml";
$columna1 = "";
 
/*
$pdf->Ln(); 
$pdf->SetFont($letra,'',9);
//Table with 20 rows and 4 columns
$pdf->SetWidths(array(35,30, 30));
//$pdf->SetWidths(array(46,46,46,46));
srand(microtime()*1000000);
$pdf->SetX(30);
$pdf->Row(array("V.R: ".$columna1, $desde." ".$hasta." ".$unidad ,  $columna2));


*/

 
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->SetFont($letra,'',10);
$pdf->Cell(40,5,"Relación Porcentual: ");
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(10,5,$razon_porcentual,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(10,5,"% ",0);

$pdf->Ln(); 
$pdf->SetX(30);
$pdf->SetFont($letra,'',10);
/*$pdf->Cell(30,5,"Valor de referencia: ");
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->Cell(30,5,"Menor de 18 %: Se sugiere realizar estudios complementarios");
$pdf->Ln(); 
$pdf->SetX(30);
$pdf->Cell(30,5,"Mayor de 18%: Buen pronóstico ");*/


/////////////////////////////

if ($observaciones != ""){
 $pdf->SetX(30);
$pdf->Cell(50,6,"OBSERVACIONES",0);
$pdf->Cell(60,6,$observaciones,0); 
}


?>
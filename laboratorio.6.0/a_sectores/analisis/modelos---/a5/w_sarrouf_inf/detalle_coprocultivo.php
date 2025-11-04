<?php 
//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_coprocultivo where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$celulas_epiteliales=$result11->fields["celulas_epiteliales"];
$leucocitos=$result11->fields["leucocitos"];
$piocitos=$result11->fields["piocitos"];
$hematies=$result11->fields["hematies"];
$mucus=$result11->fields["mucus"];
$mucus1=$result11->fields["mucus1"];
$mucus2=$result11->fields["mucus2"];
$nicolle=$result11->fields["nicolle"];
$nicolle1=$result11->fields["nicolle1"];
$nicolle2=$result11->fields["nicolle2"];
$cultivo=$result11->fields["cultivo"];
$cultivo1=$result11->fields["cultivo1"];
$cultivo2=$result11->fields["cultivo2"];

$cultivo3=$result11->fields["cultivo3"];
$cultivo4=$result11->fields["cultivo4"];
$cultivo5=$result11->fields["cultivo5"];

 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=strtoupper($result11->fields["practica"]);
$unidad=$result11->fields["unidad"];

include ("practica.php");

$pdf->Setx(30);
$tamanio = 10;
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,"Exámen en fresco:",0);  
$pdf->ln();
$pdf->Setx(30);

$pdf->Cell(55,5,'Celulas Epiteliales',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$celulas_epiteliales,0); 
$pdf->ln();
$pdf->Setx(30);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,'Leucocitos',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$leucocitos,0); 


$pdf->ln();
$pdf->Setx(30);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,'Piocitos',0); 
$pdf->SetFont('Arial','',$tamanio);;
$pdf->Cell(55,5,$piocitos,0);

$pdf->ln();
$pdf->Setx(30);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,'Hematies',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$hematies,0);

$pdf->ln();
$pdf->Setx(30);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,'Mucus',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$piocitos,0);


$pdf->ln();
$pdf->Setx(30);
$pdf->Cell(55,5,'',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$mucus1,0);

$pdf->ln();
$pdf->Setx(30);
$pdf->Cell(55,5,'',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$mucus2,0);

$pdf->ln();
$pdf->ln();
$pdf->Setx(30);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,'Coloración de Gramm Nicolle:',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$nicolle,0);

$pdf->ln();
$pdf->Setx(30);
$pdf->Cell(55,5,'',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$nicolle1,0);

$pdf->ln();
$pdf->Setx(30);
$pdf->Cell(55,5,'',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$nicolle2,0);

$pdf->ln();
$pdf->ln();
$pdf->Setx(30);
$pdf->SetFont('Arial','B',$tamanio);
$pdf->Cell(55,5,'Cultivo',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$cultivo,0);
$pdf->Cell(55,5,$cultivo3,0);




$pdf->ln();
$pdf->Setx(30);
$pdf->Cell(55,5,'',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$cultivo1,0);
$pdf->Cell(55,5,$cultivo4,0);

$pdf->ln();
$pdf->Setx(30);
$pdf->Cell(55,5,'',0); 
$pdf->SetFont('Arial','',$tamanio);
$pdf->Cell(55,5,$cultivo2,0);
$pdf->Cell(55,5,$cultivo5,0);

?>
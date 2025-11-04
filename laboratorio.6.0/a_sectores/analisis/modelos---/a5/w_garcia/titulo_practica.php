<?php 
$pdf->SetX(10);


$pdf->SetFont($letra,'BI',11);
///$pdf->Cell(100,5,$nombre_practica." ".$contador);
$pdf->Cell(100,5,$nombre_practica);
//$pdf->ln(); // conta 1

$contador = $contador + 1;

$pdf->SetFont($letra,'',10);

$pdf->SetX(130);
if ($metodo != ""){

$pdf->SetFont($letra,'',8);
$pdf->Cell(50,5,'Método: '.$metodo);
$contador = $contador + 1;
}else{
//$pdf->ln();

$pdf->SetFont($letra,'',8);
$pdf->Cell(50,5,''.$metodo);
$contador = $contador + 1;

}

if ($valor == 0){
$valor = "";
}


$pdf->ln();

$pdf->SetFont($letra,'',10);


 
$pdf->Cell(30,5,"Resultado: ");
$pdf->SetX(35);
$pdf->SetFont($letra,'B',10);
$pdf->Cell(20,5,$valor1);
 




if (($nro_practica == 771) or ($nro_practica == 8284) or ($nro_practica == 746) or ($nro_practica == 865)) {
$pdf->SetX(60);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,$unidad);
}else{
$pdf->SetX(46);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(20,5,$unidad);
}



if ($nro_practica == 875){
$saturacion = round($saturacion,2);
$saturacion = $saturacion." %";
$pdf->SetFont($letra,'',10);

$pdf->Cell(50,5,"Porcentaje de Saturación: ");

$pdf->SetFont($letra,'B',10);
$pdf->Cell(20,5,$saturacion);

}




$pdf->SetFont($letra,'B',10);

if ($observaciones != ""){
$pdf->ln();
$pdf->SetX(35);
$pdf->Cell(20,5,$observaciones);

$contador = $contador + 1;
$pdf->ln();
}
else
{
$contador = $contador + 1;
$pdf->ln();
}





?>
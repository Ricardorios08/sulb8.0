<?php 


 






 //////////

$conta_comun = $conta_comun + 1;



IF (($conta_comun == 1) or ($conta_comun == 0)){
 

}


//$pdf->Cell(50,5,'conta: '.$conta_comun);

$sql111="select * from detalle_referencia where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result111 = $db->Execute($sql111);


 $valor=utf8_decode($result111->fields["valor"]);
 $valor1=utf8_decode($result111->fields["valor"]);
$referencia=utf8_decode($result111->fields["referencia"]);
$referencia1=utf8_decode($result111->fields["referencia1"]);
$referencia2=utf8_decode($result111->fields["referencia2"]);
$referencia3=utf8_decode($result111->fields["referencia3"]);


$observaciones=utf8_decode($result111->fields["observaciones"]);

if ($nro_practica == 343){
$hierro_reservado = $valor;
}
if ($nro_practica == 875){
$saturacion = ($hierro_reservado * 70.9)/$valor;
}

if ($nro_practica == 876){
$valor_876 = $valor;
}

if ($nro_practica == 174){
$valor_174 = $valor;
}

if ($nro_practica == 1035){
$valor_1035 = $valor;
}
if ($nro_practica == 1040){
$valor_1040 = $valor;
}



 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result111 = $db->Execute($sql11);
$nombre_practica=utf8_decode(strtoupper($result111->fields["practica"]));
 
$unidad=utf8_decode($result111->fields["unidad"]);

$salto=utf8_decode($result111->fields["salto"]);

if ($salto == 1){
//$pdf->AddPage();
//$pdf->SetX(10);
}

$metodo=utf8_decode($result111->fields["metodo"]);
//$metodo = nl2br( stripslashes( htmlentities($metodo)));

$det = substr($nombre_practica,0,22);

$tipo_det=utf8_decode($result111->fields["tipo_det"]);




 if ($conta_col == 0){
include ("valores_referencia.php");
$conta_col = 1;
 }else{
include ("valores_referencia.php");
$conta_col = 0;
 }




if ($conta_comun == 5){
//$pdf->AddPage();
$conta_comun = 0;
}

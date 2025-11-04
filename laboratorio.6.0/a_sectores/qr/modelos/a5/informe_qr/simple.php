<?php 
//$pdf->AddPage();
//$pdf->Ln();
 
  $pra = 663978;
  $pra = 663976;

  $sql2="select COUNT(*) as contado from detalle join convenio_practica on (detalle.nro_practica = convenio_practica.cod_practica) where detalle.cod_grabacion = $cod_grabacion and imprimir = 1 GROUP BY detalle.nro_practica order by orden, cod_operacion";
$result2 = $db->Execute($sql2);

$contado=strtoupper($result2->fields["contado"]);

$sql2="select * from detalle join convenio_practica on (detalle.nro_practica = convenio_practica.cod_practica) where detalle.cod_grabacion = $cod_grabacion and imprimir = 1 and cod_practica in(663978, 663976, 3978, 3976) GROUP BY detalle.nro_practica order by orden, cod_operacion";
$result2 = $db->Execute($sql2);



if (!$result2) die("fallo".$db->ErrorMsg());
 while (!$result2->EOF) {
$pdf->AddPage();
$clase_guardada = $clase;

$nro_os=strtoupper($result2->fields["nro_os"]);
$nro_paciente=strtoupper($result2->fields["nro_paciente"]);
$periodo=strtoupper($result2->fields["periodo"]);
$marca=strtoupper($result2->fields["marca"]);
$lote=strtoupper($result2->fields["lote"]);
$cod_operacion=strtoupper($result2->fields["cod_operacion"]);
$año=strtoupper($result2->fields["ano"]);
$nro_afiliado=$result2->fields["nro_afiliado"];
$nro_orden=$result2->fields["nro_orden"];
$autorizacion=strtoupper($result2->fields["autorizacion"]);
$operador=strtoupper($result2->fields["operador"]);
$cod_grabacion=strtoupper($result2->fields["cod_grabacion"]);
$fecha_grabacion=strtoupper($result2->fields["fecha_grabacion"]);
$fecha=strtoupper($result2->fields["fecha"]);
$matricula=strtoupper($result2->fields["matricula"]);
$prescriptor=strtoupper($result2->fields["medico"]);
$confirmada=strtoupper($result2->fields["confirmada"]);
$nro_practica=strtoupper($result2->fields["nro_practica"]);
$medico=strtoupper($result2->fields["medico"]);
$clase=strtoupper($result2->fields["clase"]);
$nro_ref=strtoupper($result2->fields["nro_ref"]);
 $decimal=strtoupper($result2->fields["decimal"]);
$enter=strtoupper($result2->fields["enter"]);

if ($enter == 1){
	$pdf->AddPage();
 
}

$conte = $conte + 1;


switch ($clase){
/*case "0":{include ("comun.php");break;}
case "1":{include ("complejos.php"); $contador = 1;   break;}
case "2":{include ("modulos.php");break;}
case "3":{include ("texto.php");break;}*/
case "4":{include ("mostrar_complejos.php");break;}
}

$b = "firma_cala.jpg";
$pdf->Image('../../../logos/'.$b,165,215,45);

$result2->MoveNext();



	}

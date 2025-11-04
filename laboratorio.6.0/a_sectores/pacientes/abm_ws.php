<style type="text/css">
<!--
.Estilo55 {font-family: "Trebuchet MS"; font-size: 10px; }
.Estilo56 {font-family: "Trebuchet MS"; font-weight: bold; }
.Estilo63 {font-family: "Trebuchet MS"; font-size: 12px; font-weight: bold; }
.Estilo65 {font-family: "Trebuchet MS"; font-size: 14px; }
.Estilo41 {font-family: "Trebuchet MS"; font-size: 12px; }
-->
</style>
<body onUnload="window.opener.openedImprimir=0;" onLoad="window.print(); window.close();">
<?php
include("../../conexiones/config.inc.php");
require_once("../../nusoap/lib/nusoap.php");

$wsdl='https://sistemadeordenes.com.ar/sulb/nusoap/lib/servicio_ordenes.php?wsdl';
$client=new nusoap_client($wsdl, 'wsdl');  
$param1=array('sql'=>$nro_os); 
$response= $client->call('nro_os', $param1);
$nro_os1 = $response;

if ($nro_os1 == "NO EXISTE OBRA SOCIAL EN ABM"){
$leyenda = "NO EXISTE OBRA SOCIAL EN ABM";
include ("../../alertas/campo_informacion2.php");
EXIT;
}


 $sql="select * from datos_os where nro_os = $nro_os";
 $result = $db->Execute($sql);

$sigla=strtoupper($result->fields["sigla"]);
$denominacion=strtoupper($result->fields["denominacion"]);


$sql10="select * from ordenes WHERE cod_grabacion = '$cod_grabacion'";
$result10 = $db->Execute($sql10);

$nro_os=strtoupper($result10->fields["nro_os"]);

$nro_paciente=strtoupper($result10->fields["nro_paciente"]);


$nro_afiliado=strtoupper($result10->fields["nro_afiliado"]);
$fecha=strtoupper($result10->fields["fecha"]);
$fecha_realizacion=strtoupper($result10->fields["fecha_realizacion"]);
$medico=$result10->fields["medico"];
$hoy = date("Y-m-d");
$hoy1 = date("Ymd");


 $autorizacion=strtoupper($result10->fields["autorizacion"]);
 $autorizacion_ws=strtoupper($result10->fields["autorizacion_ws"]);

 $sql10="select * from pacientes WHERE nro_paciente = '$nro_paciente'";
$result10 = $db->Execute($sql10);

$apellido=$result10->fields["apellido"];
$nombre=$result10->fields["nombre"];
$plan=strtoupper($result10->fields["plan"]);
$nombre_afiliado = $apellido." ".$nombre;





$sql = "INSERT INTO `a_ordenes_encabezado` (`nro_autorizacion`) VALUES (NULL)";
 
$wsdl='https://sistemadeordenes.com.ar/sulb/nusoap/lib/servicio_ordenes.php?wsdl';
$client=new nusoap_client($wsdl, 'wsdl');  
$param1=array('sql'=>$sql); 
$response= $client->call('pacientes', $param1);
$nro_autorizacion = $response;


 $dia11 = substr($hoy1,6,2);
  $mes11= substr($hoy1,4,2);
   $anio11 = substr($hoy1,0,4);

$fecha_osde = $dia11."/".$mes11."/".$anio11;



if (($nro_os == 1041) or ($nro_os == 2042) or ($nro_os == 3771) or ($nro_os == 4723)){

list($ape1,$nom1) = explode("'",$mensaje_printer);

$mensaje_printer = $ape1." ".$nom1;

   $sql = "UPDATE `ordenes` SET `autorizacion` = '$nro_autorizacion'  ,`autorizacion_ws` = '$transaccion' , `marca` = '$marca' , `fecha_osde` = '$fechaTrx' , `hora_osde`= '$HoraTrx' , `cuit_osde`= '$cuit_prestador' , `mensaje_osde`= '$mensaje_printer'  WHERE `cod_grabacion` = $cod_grabacion;";
mysql_query($sql);

}elseif ($nro_os == 5080){
$nro_autorizacion = $Nroautorizacion;
   $sql = "UPDATE `ordenes` SET `autorizacion` = '$Nroautorizacion'  ,`autorizacion_ws` = '$Nroautorizacion' , `marca` = '' , `fecha_osde` = '$hoy1' , `hora_osde`= '$HoraTrx' , `cuit_osde`= '$cuit' , `mensaje_osde`= '$Descripcionrespuesta'  WHERE `cod_grabacion` = $cod_grabacion;";
mysql_query($sql);

}elseif ($nro_os == 5543){
$nro_autorizacion = $Nroautorizacion;
   $sql = "UPDATE `ordenes` SET `autorizacion` = '$Nroautorizacion'  ,`autorizacion_ws` = '$Nroautorizacion' , `marca` = '' , `fecha_osde` = '$hoy1' , `hora_osde`= '$HoraTrx' , `cuit_osde`= '$cuit' , `mensaje_osde`= '$Descripcionrespuesta'  WHERE `cod_grabacion` = $cod_grabacion;";
mysql_query($sql);


}elseif ($nro_os == 5396){
	$nro_autorizacion = $Nroautorizacion;
     $sql = "UPDATE `ordenes` SET `autorizacion` = '$Nroautorizacion'  ,`autorizacion_ws` = '$Nroautorizacion' , `marca` = '' , `fecha_osde` = '$hoy1' , `hora_osde`= '$HoraTrx' , `cuit_osde`= '$cuit' , `mensaje_osde`= '$Descripcionrespuesta'  WHERE `cod_grabacion` = $cod_grabacion;";
mysql_query($sql);

}elseif ($nro_os == 5073){
	$nro_autorizacion = $Nroautorizacion;
     $sql = "UPDATE `ordenes` SET `autorizacion` = '$Nroautorizacion'  ,`autorizacion_ws` = '$Nroautorizacion' , `marca` = '' , `fecha_osde` = '$hoy1' , `hora_osde`= '$HoraTrx' , `cuit_osde`= '$cuit_prestador' , `mensaje_osde`= '$Descripcionrespuesta'  WHERE `cod_grabacion` = $cod_grabacion;";
mysql_query($sql);

}else{
 $sql = "UPDATE `ordenes` SET `autorizacion` = '$nro_autorizacion'  ,`autorizacion_ws` = '$nro_autorizacion' , `marca` = '$marca'  , `fecha_osde` = '$hoy1'   WHERE `cod_grabacion` = $cod_grabacion;";
mysql_query($sql);
}




///////////////////   NUSOAP  ///////////





$sql10="select * from detalle WHERE cod_grabacion = '$cod_grabacion'";
$result10 = $db->Execute($sql10);

if (!$result10) die("fallo 1".$db->ErrorMsg());
 while (!$result10->EOF) {
$nro_os=strtoupper($result10->fields["nro_os"]);
//$nro_afiliado=strtoupper($result10->fields["nro_afiliado"]);
$medico=$result10->fields["medico"];
$nro_practica=$result10->fields["nro_practica"];


$sql8="select * from convenio_practica where cod_practica = '$nro_practica' ";
$result8 = $db->Execute($sql8);
$practica=strtoupper($result8->fields["practica"]);
$categoria=strtoupper($result8->fields["categoria"]);
$honorarios=strtoupper($result8->fields["honorarios"]);





IF ($categoria != 0){

$hoy = date("Y-m-d");

   $sql = "INSERT INTO `a_ordenes` (`codbioq`, `nroautored`, `nroafi`, `codpres`, `cantidad`, `matpresc`, `fecpresc`, `fecrea`, `fecauto`, `codseg`, `nro_os` , `nombre_afiliado` , `autorizacion_os`) VALUES ('$nro_laboratorio1', '$nro_autorizacion', '$nro_afiliado', '$nro_practica', '1', '$medico', '$fecha', '$fecha_realizacion', '$hoy', '$codseg', '$nro_os' , '$nombre_afiliado' , '$transaccion' );";
$wsdl='https://sistemadeordenes.com.ar/sulb/nusoap/lib/servicio_ordenes.php?wsdl';
$client=new nusoap_client($wsdl, 'wsdl');  
$param1=array('sql'=>$sql); 
$response= $client->call('pacientes', $param1);


}



////////////////////////////////////
$result10->MoveNext();
	}


/*
if ($nro_os != 1041){
exit;
}

if ($nro_os != 2042){
	exit;
}

*/


if (($nro_os != 1041) and ($nro_os != 2042) and ($nro_os != 3771) and ($nro_os != 5080) and ($nro_os != 5543) and ($nro_os != 5396) and ($nro_os != 5073) and ($nro_os != 4723) and ($nro_os != 5543)){

$leyenda = "N° ABM ".$nro_autorizacion;


?>
<table width="216" border="0" cellpadding="0">
  <tr>
    <th colspan="4" bgcolor="#B8B8B8" scope="col"><span class="Estilo56">N° REGISTRACION: <?PHP echo $nro_autorizacion;?></span></th>
  </tr>
  <tr>
    <td colspan="4" bgcolor="#F0F0F0"><div align="center" class="Estilo65"></div></td>
  </tr>
  <tr>
    <td colspan="4" bgcolor="#F0F0F0"><span class="Estilo41">OBRA SOCIAL: <strong><?PHP echo $sigla;?> (<?PHP echo $nro_os;?>)</strong></span></td>
  </tr>
  <tr>
  <td colspan="4" bgcolor="#F0F0F0"><span class="Estilo41">PRESTADOR: <strong><?PHP echo $nro_laboratorio1;?> <?PHP echo $prestador;?> </strong></span></td>
  </tr>
  <tr>
      <td colspan="4" bgcolor="#F0F0F0"><span class="Estilo41">PLAN: <strong><?PHP echo $plan;?></strong></span></td>
  </tr>
  <tr>
    <td colspan="4"><span class="Estilo41">FECHA <?php echo $fecha_osde;?></span></td>
  </tr>

  <tr>
    <td colspan="4"><span class="Estilo41">AFILIADO <?php echo $apellido;?> <?php echo $nombre;?></span></td>
  </tr>

  <tr>
    <td colspan="4"><span class="Estilo41">N&deg; AFILIADO <?php echo $nro_afiliado;?></span></td>
  </tr>

  <tr>
    <td colspan="4" bgcolor="#F0F0F0"><div align="center"><span class="Estilo65">Practicas:</span></div></td>
  </tr>
 
  
  <?php

 $sql8="select * from planes_os where nro_os = $nro_os and nombre_plan = 'TODOS'";
$result8 = $db->Execute($sql8);

 $nombre_plan=$result8->fields["nombre_plan"];
  
  $comunes1=$result8->fields["comunes"];
$especiales1=$result8->fields["especiales"];
 $alta1=$result8->fields["alta"];



 $sql10="select * from detalle where cod_grabacion = $cod_grabacion order by orden, cod_operacion";
$result10 = $db->Execute($sql10);

if (!$result10) die("fallo".$db->ErrorMsg());
 while (!$result10->EOF) {

 $nro_practica=strtoupper($result10->fields["nro_practica"]);
 $categoria=strtoupper($result10->fields["categoria"]);



switch ($categoria){
	case "1":{$valor = $honorarios * $uh;$categori = "COM";break;}
	case "2":{$valor = $honorarios * $uh_especiales;$categori = "ESP";break;}
	case "3":{$valor = $honorarios * $uh_alta;$categori = "ALT";break;}
}

$sql8="select * from a_practicas_rechazadas where cod_practica = '$nro_practica' and nro_os = $nro_os and plan = '$plan'";
$result8 = $db->Execute($sql8);
$cod_practi=$result8->fields["cod_practica"];
$motivo=$result8->fields["motivo"];
$fecha4=$result8->fields["fecha"];
$tipo=$result8->fields["tipo"];

IF ($cod_practi == ""){
$sql8="select * from a_practicas_rechazadas where cod_practica = '$nro_practica' and nro_os = $nro_os";
$result8 = $db->Execute($sql8);
$cod_practi=$result8->fields["cod_practica"];
$motivo=$result8->fields["motivo"];
$fecha4=$result8->fields["fecha"];
$tipo=$result8->fields["tipo"];
}


$dia4 = substr($fecha4,8,2);
$mes4 = substr($fecha4,5,2);
$anio4 = substr($fecha4,0,4);
$fecha4 = $dia4."/".$mes4."/".$anio4;


if ($cod_practi != ""){
$motivo1 = "RECHAZA PRACTICA N° ".$cod_practica."  ".$nombre_practica." de la Obra Social: ".$sigla." (".$nro_os.") MOTIVO: ".$motivo." FECHA INHIBICION: (".$fecha4.")";
$autorizar = "AUTORICE PRACTICA O SERA DEBITADA";
}else
	 {
$autorizar = "";
	 }


$sql8="select * from convenio_practica where cod_practica = '$nro_practica' ";
$result8 = $db->Execute($sql8);
$practica=strtoupper($result8->fields["practica"]);
$categoria=strtoupper($result8->fields["categoria"]);
$honorarios=strtoupper($result8->fields["honorarios"]);

 

if (($comunes1 == "SI") and ($categoria == 1)){$autorizar = "AUTORIZAR";}
if (($especiales1== "SI") and ($categoria == 2)){$autorizar = "AUTORIZAR";}
if (($alta1== "SI")and ($categoria == 3)){$autorizar = "AUTORIZAR";}


if ($tipo == "R"){$autorizar = "RECHAZADA";}





/*
 ECHO $sql8="select * from a_practicas_rechazadas where cod_practica = '$nro_practica' and nro_os = $nro_os";
$result8 = $db->Execute($sql8);
$cod_practi=$result8->fields["cod_practica"];
$motivo=$result8->fields["motivo"];
$fecha4=$result8->fields["fecha"];

$dia4 = substr($fecha4,8,2);
$mes4 = substr($fecha4,5,2);
$anio4 = substr($fecha4,0,4);
$fecha4 = $dia4."/".$mes4."/".$anio4;


if ($cod_practi != ""){
$motivo1 = "RECHAZA PRACTICA N° ".$cod_practica."  ".$nombre_practica." de la Obra Social: ".$sigla." (".$nro_os.") MOTIVO: ".$motivo." FECHA INHIBICION: (".$fecha4.")";
$autorizar = "AUTORICE PRACTICA O SERA DEBITADA";
}
 

  $sql8="select * from planes_os where nro_os = $nro_os and nombre_plan = 'TODOS'";
$result8 = $db->Execute($sql8);

 $nombre_plan=$result8->fields["nombre_plan"];
 $comunes=$result8->fields["comunes"];
$especiales=$result8->fields["especiales"];
 $alta=$result8->fields["alta"];

if (($comunes1 == "SI") and ($categoria == 1)){$autorizar = "AUTORIZAR";}
if (($especiales1== "SI") and ($categoria == 2)){$autorizar = "AUTORIZAR";}
if (($alta1== "SI")and ($categoria == 3)){$autorizar = "AUTORIZAR";}


$sql8="select practica from convenio_practica where cod_practica = '$nro_practica' ";
$result8 = $db->Execute($sql8);
$practica=strtoupper($result8->fields["practica"]);
$categoria=strtoupper($result8->fields["categoria"]);
$honorarios=strtoupper($result8->fields["honorarios"]);

*/

if ($categoria != 0){
?>

  <tr>
    <td width="38" height="18"><span class="Estilo55"><?php echo $nro_practica;?></span></td>
    <td width="104"><span class="Estilo55"><?php echo $practica;?></span></td>
    <td width="66"><div align="center"><span class="Estilo55"><?php echo $autorizar;?></span></div></td>
  </tr>
<?php

}

$result10->MoveNext();
		}

?>

  <tr>
    <td height="48" colspan="3" bgcolor="#F0F0F0"><div align="center" class="Estilo56">
      <div align="center">SULB - ABM <?php echo $anio = date("Y");?> </div>
    </div></td>
  </tr>
</table>
<?php


}


EXIT;




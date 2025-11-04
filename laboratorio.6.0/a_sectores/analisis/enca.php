<style type="text/css">
<!--
.Estilo3 {font-weight: bold}
-->
</style>

<style type="text/css">
<!--
body,td,th {
  font-family: Arial, Helvetica, sans-serif;
  font-size: 12px;
  color: #000000;
}
.Estilo2 {
  font-size: 12px;
  font-family: Arial, Helvetica, sans-serif;
}
.Estilo25 {color: #FFFFFF}
.Estilo26 {font-size: 10px; color: #FFFFFF; }
.Estilo27 {color: #FFFFFF; font-family: "Trebuchet MS"; }
.Estilo28 {font-family: "Trebuchet MS"}
.Estilo29 {font-size: 10px; color: #FFFFFF; font-family: "Trebuchet MS"; }
.Estilo31 {
  font-family: "Trebuchet MS";
  font-size: 24px;
  font-weight: bold;
}
.Estilo32 {font-size: 24px}
.Estilo40 {font-family: "Trebuchet MS"; font-size: 14px; font-weight: bold; }
.Estilo30 {font-size: 16px}
.Estilo41 {
  font-family: "Trebuchet MS";
  font-size: 16px;
  font-weight: bold;
  color: #0000FF;
}
.Estilo42 {
  font-size: 24px;
  font-weight: bold;
}
-->
</style>

<link href="../../menus.css" rel="stylesheet" type="text/css" />
<link href="../../css/botonera.css" rel="stylesheet" type="text/css" />

<FORM ACTION="emision_mod.php" METHOD = "POST" name="form" class="Estilo3">

<?php

 $nro_practica = $_REQUEST['nro_practica'];
$cod_grabacion = $_REQUEST['cod_grabacion'];



$idgenerado = $cod_grabacion;


 


if ($nro_practica != ""){

include("../../conexiones/config.inc.php");
 $sql="select * from convenio_practica where cod_practica = $nro_practica";
$result = $db->Execute($sql);

$practica=strtoupper($result->fields["practica"]);
 


  $sql2="select * from ordenes  where cod_grabacion = $cod_grabacion";
$result2 = $db->Execute($sql2);

$nro_os=strtoupper($result2->fields["nro_os"]);
  $nro_paciente=strtoupper($result2->fields["nro_paciente"]);
$periodo=strtoupper($result2->fields["periodo"]);
$marca=strtoupper($result2->fields["marca"]);
$lote=strtoupper($result2->fields["lote"]);
$cod_operacion=strtoupper($result2->fields["cod_operacion"]);
$anio=strtoupper($result2->fields["ano"]);
$nro_afiliado=$result2->fields["nro_afiliado"];
$nro_orden=$result2->fields["nro_orden"];
$autorizacion=strtoupper($result2->fields["autorizacion"]);
$operador=strtoupper($result2->fields["operador"]);
$cod_grabacion=strtoupper($result2->fields["cod_grabacion"]);
$fecha_grabacion=strtoupper($result2->fields["fecha"]);
$fecha=strtoupper($result2->fields["fecha"]);
$matricula=strtoupper($result2->fields["matricula"]);
$prescriptor=strtoupper($result2->fields["medico"]);
$confirmada=strtoupper($result2->fields["confirmada"]);
$fecha=strtoupper($result2->fields["fecha"]);
$validada=strtoupper($result2->fields["validada"]);

$sql8="select prioridad,clase, deriva from convenio_practica where cod_practica = '$nro_practica' ";
$result8 = $db->Execute($sql8);
$prioridad=strtoupper($result8->fields["prioridad"]);
$clase=strtoupper($result8->fields["clase"]);
$deriva=strtoupper($result8->fields["deriva"]);

  $sql2="select * from detalle  where cod_grabacion = $cod_grabacion order by orden desc";
$result2 = $db->Execute($sql2);

$orden=$result2->fields["orden"] + 1;

 


if ($practica != ""){
 
       $sql ="INSERT INTO `detalle` ( `cod_grabacion` , `nro_os` , `nro_paciente` , `nro_orden` , `nro_practica` , `valor` , `periodo` , `ano` , `nro_factura` , `confirmada` , `cod_operacion` , `marca` , `lote`, `operador` , `categoria` , `coseguro` , `tipo_fact` , `prioridad` , `imprimir` , `deriva` , `cod_mega` , `nro_lab` , `fecha` , `clase` , `enter` , `nro_ref` , `orden`) VALUES ('$idgenerado' , '$nro_os' , '$nro_paciente' , '$nro_orden' , '$nro_practica' , '$valor' ,'$periodo' , '$anio' , '$nro_factura' , '$confirmada' , '' , '$marca' , '$lote' , '$operador' , '' , '' , '' , '$prioridad' , '1' , '$deriva' , '' , '' , '$fecha_grabacion' , '$clase' , '' , '' , '$orden')";
mysql_query($sql);

 $cod_operacion = mysql_insert_id();






if ($nro_practica == 711){
$sql = "INSERT INTO detalle_orina (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `densidad`, `color`, `aspecto`, `sedimento`, `reaccion`, `proteinas`, `glucosa`, `biliares`, `cetonicos`, `hemoglobina`, `epiteliales`, `leucocito`, `piocitos`, `hematies`, `cilindros`, `mucus`, `uratos`, `observaciones`) VALUES ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '')";
mysql_query($sql);
 
}elseif ($nro_practica == 475){

$sql = "INSERT INTO detalle_hemo (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `hematies`, `hemoglobina`, `hematocrito`, `reticulocitos`, `plaquetas`, `mcv`, `mch`, `mchc`, `leucocitos`, `neutro_cayado`, `neutro_segmentado`, `eosinofilos`, `basofilos`, `linfocitos`, `monocitos`, `carac_plaquetas`, `carac_leucocitos`, `carac_hematies`, `observaciones`) VALUES ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '')";
mysql_query($sql);
}elseif ($nro_practica == 764){
 $sql = "INSERT INTO detalle_proteino (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `albumina`, `alfa1`, `alfa2`, `beta`, `gamma`, `relacion_ag`, `proteinas_totales`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '', '', '', '', '', '')";
mysql_query($sql);

}elseif ($nro_practica == 413){
 $sql = "INSERT INTO detalle_curva (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `basal`, `a30`, `a60`, `a120`, `a180`, `basal_mg`, `a30mg`, `a60mg`, `a120mg`, `a180mg`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '', '', '', '', '', '' , '' , '' , '')";
mysql_query($sql);

}elseif ($nro_practica == 110){
 $sql = "INSERT INTO detalle_bilirrubina (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `total`, `directa`, `indirecta`, `observaciones`
) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '', '')";
mysql_query($sql);
}elseif ($nro_practica == 13){
 $sql = "INSERT INTO detalle_aglutininas (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `salino`, `albuminoso`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '')";
mysql_query($sql);

}elseif ($nro_practica == 546){
 $sql = "INSERT INTO detalle_iono (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `natremia`, `kalemia`, `cloremia`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '')";
mysql_query($sql);
}elseif ($nro_practica == 193){
 $sql = "INSERT INTO detalle_clearence (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `creatinemia`, `creatinuria`, `diuresis`, `sup_corporal`, `clearence`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '' , '' , '')";
mysql_query($sql);
}elseif ($nro_practica == 481){
 $sql = "INSERT INTO detalle_hepatograma (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `aspartato`, `alanina`, `fosfatasa`, `total`, `directa`, `indirecta`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '' , '', '' , '')";
mysql_query($sql);

}elseif ($nro_practica == 2734){
 $sql = "INSERT INTO detalle_antigeno (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `enzima`, `elisa`, `razon_porcentual`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '' )";
mysql_query($sql);


}elseif ($nro_practica == 136){
  $sql = "INSERT INTO detalle_calcio (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`,  `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' )";
mysql_query($sql);


}elseif ($nro_practica == 363){
 $sql = "INSERT INTO detalle_fosforo (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' )";
mysql_query($sql);


}elseif ($nro_practica == 654){
 $sql = "INSERT INTO detalle_magnesio (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' )";
mysql_query($sql);

}elseif ($nro_practica == 767){
 $sql = "INSERT INTO detalle_proteinura (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' )";
mysql_query($sql);

}elseif ($nro_practica == 35){
 $sql = "INSERT INTO detalle_antibiograma (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `s1`, `s2`, `s3`, `s4`, `s5`, `r1`, `r2`, `r3`, `r4`, `r5`, `observaciones`
) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '', '', '' , '', '', '' , '', '' )";
mysql_query($sql);

}elseif ($nro_practica == 105){
 $sql = "INSERT INTO detalle_bacteriologico (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `muestra`, `color`, `aspecto`, `obs_micro`, `nicolle`, `cultivo`, `observaciones` ) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '', '', '' , '' )";
mysql_query($sql);

}elseif ($nro_practica == 547){
 $sql = "INSERT INTO detalle_iono_urinario (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `resultado` ,`sodio`, `potasio`, `cloro`, `observaciones`
 ) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '' ,  '', '', '' , '' )";
mysql_query($sql);


}elseif ($nro_practica == 171){
 $sql = "INSERT INTO detalle_coagulograma ( `cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `min`, `seg`, `porcentaje`, `ttpk_seg`, `observaciones`
 ) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '', '' )";
mysql_query($sql);


}elseif ($nro_practica == 615){
 $sql = "INSERT INTO detalle_lipidograma ( `cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `suero`, `quilomicrones`, `beta`, `prebeta`, `alfa`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '', '', '' )";
mysql_query($sql);

}elseif ($nro_practica == 762){
 $sql = "INSERT INTO detalle_lipidogramaa ( `cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `protidemia`, `globulinas`, `albumina`, `relacion_ag`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '', '', '' , '', '' )";
mysql_query($sql);


}else{
 $sql = "INSERT INTO detalle_referencia ( `cod_grabacion` , `nro_os` , `nro_paciente` , `nro_orden` ,`nro_practica` ,`valor` ,`referencia` ,`observaciones` ,`referencia1` , `referencia2` ,`referencia3` ,`cod_operacion` ) VALUES ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica'  , '', '', '' , '' , '' , '' , '$cod_operacion');";
mysql_query($sql);
 }


}

}


//include("../../funciones/funciones.php");




   $sql2="select * from ordenes where cod_grabacion = $cod_grabacion";
$result2 = $db->Execute($sql2);



$nro_os=strtoupper($result2->fields["nro_os"]);
$nro_paciente=strtoupper($result2->fields["nro_paciente"]);
$fecha=strtoupper($result2->fields["fecha_grabacion"]);
$nombre_medico=strtoupper($result2->fields["nombre_medico"]); 
$medico=strtoupper($result2->fields["medico"]); 
$autorizacion_ws=strtoupper($result2->fields["autorizacion_ws"]); 
$lote=strtoupper($result2->fields["lote"]); 
$validada=strtoupper($result2->fields["validada"]); 
$validada_por=strtoupper($result2->fields["validada_por"]); 

$id_sisa=strtoupper($result2->fields["id_sisa"]); 
$id_sisa_codigo_barra=$result2->fields["id_sisa_codigo_barra"]; 


$sql="select * from validadores where cod_validador = $validada_por";
$result = $db->Execute($sql);
$nombre_validador=$result->fields["nombre_validador"];

$sql="select * from pacientes where nro_paciente = $nro_paciente";
$result = $db->Execute($sql);
$nombre=strtoupper($result->fields["nombre"]);
$apellido=strtoupper($result->fields["apellido"]);
$nro_documento=strtoupper($result->fields["nro_documento"]); 


$nombre = $nombre;
$dia = substr($fecha,8,2);
$mes= substr($fecha,5,2);
$anio = substr($fecha,0,4);

$fecha = $dia."-".$mes."-".$anio;



?>
<table width="850" border="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr bgcolor="#CECECE">
    <td height="34" colspan="4"><div class="Estilo42" align="center">DATOS PERSONALES </div></td>
  </tr>
  <tr>
    <td width="110" height="21" bgcolor="#CECECE"><div align="center" class="Estilo50">
      <div align="right">NOMBRE Y APELLIDO </div>
    </div></td>
    <td width="5" colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td colspan="2" bgcolor="#EDEDED"><div align="center" class="Estilo50 Estilo2">
      <div align="left">	  <a href="../pacientes/buscar_paciente.php?palabra=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha_grabacion");?>"><?php echo $apellido;?> <?php echo $nombre;?> <?php echo $nro_paciente;?></a></div>
    </div></td>
<tr>

 <td width="110" valign="middle" bgcolor="#CCCCCC"><div align="right"><a href="../grabacion/grabar_nuevo\grabacion_ordenes.php?nro_paciente=<?php print("$nro_paciente");?>&&nro_os=<?php print("$nro_os");?>&&usuario=<?php print("$usuario");?>"> </a>PACIENTE:</div></td>
   
   <td width="5" valign="middle" bgcolor="#EDEDED"><!--DWLayoutEmptyCell-->&nbsp;</td>

<td width="259" colspan="-2" valign="middle" bgcolor="#EDEDED"><span class="Estilo40"><?php echo $apellido;?> <?php echo $nombre;?> (<?php echo $nro_paciente;?>)</span></td>
   
	<td width="393" rowspan="4" bgcolor="#EDEDED"><div align="center">
      <div align="center" style="width: 100%; height: 90px;">
	 
	  <a href="modelos/elegir_modelos.php?nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha");?>&&modulo=<?php print("$modulo");?>" class="bot_receta1com">
	  <img src="../pac/alta.png" width="70" height="70" border="0" alt="" />Imprimir Informe</a>

	  <a class="bot_receta2com" href="../pacientes/autorizar_osde.php?nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha_grabacion");?>&&nro_afiliado=<?php print("$nro_afiliado");?>&&modulo=<?php print("$modulo");?>&&usuario=<?php print("$usuario");?>" target = "central">
	  <img src="../pac/editar.png" width="70" height="70" border="0" alt="" />Autorizar Orden</a>

	  <a class="bot_receta3com" href="../pacientes/anular_osde.php?nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha_grabacion");?>&&nro_afiliado=<?php print("$nro_afiliado");?>&&modulo=<?php print("$modulo");?>&&usuario=<?php print("$usuario");?>">
	  <img src="../pac/borrar.png" width="70" height="70" border="0" alt="" />Anular Autorizacion</a>
	  
	  
<?php	  $sql="select * from ordenes WHERE cod_grabacion = $cod_grabacion";
$result = $db->Execute($sql);
$fecha11=$result->fields["fecha"];
$dia = substr($fecha11,8,2);
$mes= substr($fecha11,5,2);
$anio = substr($fecha11,0,4);
$fecha11 = $dia."-".$mes."-".$anio;

?>


	  <!-- <a class="bot_receta4com" href="../qr/modelos/elegir_modelos.php?nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha11");?>&&modulo=<?php print("$modulo");?>&&usuario=<?php print("$usuario");?>" target = "central">
	  <img src="../../imagenes/qr.ico" width="70" height="70" border="0" alt="" />QR</a>	  -->
	  
	  
	  	  <a class="bot_receta4com" href="../pacientes/ficha.php?nro_paciente=<?php print("$nro_paciente");?>&&usuario=<?php print("$usuario");?>" target = "central">
	  <img src="../../imagenes/qr.ico" width="70" height="70" border="0" alt="" />QR</a>	  
	  
	  </div>
    </div></td>
  </tr>
  <tr bgcolor="#FFFFFF">
    <td height="21" valign="middle" bgcolor="#CECECE"><div align="right">EDAD</div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td bgcolor="#EDEDED"><?php echo strtoupper($edad);?></td>
    </tr>
  <tr bgcolor="#FFFFFF">
    <td height="21" valign="middle" bgcolor="#CECECE"><div align="center" class="Estilo50">
      <div align="right">PROTOCOLO:</div>
    </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td bgcolor="#EDEDED"><div align="center" class="Estilo50 Estilo2">
      <div align="left"><?php echo $cod_grabacion;?></div>
    </div></td>
    </tr>
  <tr bgcolor="#FFFFFF">
    <td height="21" bgcolor="#CECECE"><div align="center" class="Estilo50">
      <div align="right">DOCUMENTO:</div>
    </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td bgcolor="#EDEDED"><div align="left" class="Estilo50">
      <?php echo $nro_documento;?></div>
    </div></td>
    </tr>
  <tr bgcolor="#FFFFFF">
    <td height="24" bgcolor="#CECECE"><div align="right">MATRICULA </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td bgcolor="#EDEDED"><strong><?php echo $medico;?>
    </strong></td>
    <td bgcolor="#EDEDED"><!--DWLayoutEmptyCell-->&nbsp;</td>
  </tr>
  <tr bgcolor="#FFFFFF">
    <td height="24" bgcolor="#CECECE"><div align="center" class="Estilo50">
        <div align="right">MEDICO:</div>
    </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td bgcolor="#EDEDED"><div align="center" class="Estilo50 Estilo4"><strong>
        <div align="left">
          <input style="-moz-appearance: -moz-win-browsertabbar-toolbox;" name="nombre_medico" type="text" id="nombre_medico" value="<?php echo $nombre_medico;?>" size="35">
        </div>
    </strong></div></td>
    <td width="393" bgcolor="#EDEDED"><!--DWLayoutEmptyCell-->&nbsp;</td>
  </tr>
  <tr bgcolor="#FFFFFF">
    <td height="27" bgcolor="#CECECE"><div align="center" class="Estilo50">
      <div align="right">FECHA:</div>
    </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td width="259" bgcolor="#EDEDED"><div align="center" class="Estilo50 Estilo4"><strong>
      <div align="left"><strong>
        <input style="-moz-appearance: -moz-win-browsertabbar-toolbox;" name="dia_orden" type="text" id="dia_orden" value="<?php echo $dia;?>" size="2" maxlength="2">
/ 
<input style="-moz-appearance: -moz-win-browsertabbar-toolbox;" name="mes_orden" type="text" id="mes_orden" value="<?php echo $mes;?>" size="2" maxlength="2">
/
<input style="-moz-appearance: -moz-win-browsertabbar-toolbox;" name="anio_orden" type="text" id="anio_orden" value="<?php echo $anio;?>" size="4" maxlength="4">
<input type="submit" name="enviar2" value="MODIFICAR" />
      </strong></div>
    </div></td>
    <td width="393" bgcolor="#EDEDED"><!--DWLayoutEmptyCell-->&nbsp;</td>
  </tr>
  <tr bgcolor="#FFFFFF">
    <td height="21" bgcolor="#CECECE"><div align="center" class="Estilo50">
      <div align="right">OBRA SOCIAL:</div>
    </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td bgcolor="#EDEDED"><div align="left"><strong><span class="Estilo51"><span class="Estilo50"><?php echo $nombre_os;?> <?php echo $nro_os;?></span></span></strong></div></td>
  <?php if ($id_sisa  == 0){?>
    <td colspan="2" bgcolor="#EDEDED"><div align="center"> <?php echo $id_sisa;?> <a href="../sisa/enviar_sisa.php?nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha_grabacion");?>&&nro_afiliado=<?php print("$nro_afiliado");?>&&modulo=<?php print("$modulo");?>&&usuario=<?php print("$usuario");?>">INFORMAR NEGATIVO SISA POR AMPLIFICACION ISOTERMICA</a> </div></td>
<?php }else{?>
<td width="72" colspan="2" bgcolor="#EDEDED"><div align="center">N° SISA: <?php echo $id_sisa;?></div></td>
<?php }?>
  </tr>
  <tr bgcolor="#FFFFFF">
    <td height="24" bgcolor="#CECECE"><div align="right">VALIDAR WEB</div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td valign="top" bgcolor="#EDEDED"><strong>
      <?php if ($validada == 1){?>
      <input name="validada" type="checkbox" id="validada" value="0" checked>
      <?php }else{?>
      <input name="validada" type="checkbox" id="validada" value="1">
      <?php } 
	?>
      <input type="submit" name="enviar" value="VALIDAR WEB" />
    </strong></td>
    <td bgcolor="#EDEDED"><div align="center">Codigo Barra SISA: <strong>
      <input style="-moz-appearance: -moz-win-browsertabbar-toolbox;" name="id_sisa_codigo_barra" type="text" id="id_sisa_codigo_barra" value="<?php echo $id_sisa_codigo_barra;?>" size="15">
    </strong><strong>
    <input type="submit" name="enviar" value="AGREGAR CODIGO" />
    </strong></div></td>
  </tr>
  <tr bgcolor="#FFFFFF">
    <td height="24" bgcolor="#CECECE"><div align="right">VALIDADO POR </div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td valign="top" bgcolor="#EDEDED">
<?php 
 $sql = "SELECT * FROM validadores";
$result = $db->Execute($sql);
echo "<select name=validada_por[]  id =validado_por onKeyPress='return verif_caracter(this,event)'>";
?>
	<optgroup label="SELECCIONADA">        
		     <option value="<?php echo $validador_por;?>"><?php echo $nombre_validador;?></option>
	

 

	  <?php

echo"<option value='sin'>Seleccione Validador</option>";

if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$cod_validador=$result->fields["cod_validador"];
 $nombre_validador=$result->fields["nombre_validador"];
 
echo"<option value='$cod_validador'>$nombre_validador</option>";
$result->MoveNext();
	}
echo"</select>";

?>

      <strong>
      <input type="submit" name="enviar" value="VALIDAR" />
      </strong> </td>
    <td bgcolor="#EDEDED"><div align="center"></div></td>
  </tr>
  <tr>
    <td height="24" bgcolor="#CECECE"><div align="right">LOTE P/ SEPARAR</div></td>
    <td colspan="-3" bgcolor="#EDEDED">&nbsp;</td>
    <td valign="top" bgcolor="#EDEDED"><strong>
      <input style="-moz-appearance: -moz-win-browsertabbar-toolbox;" name="lote" type="text" id="lote" value="<?php echo $lote;?>" size="20">
      <input type="submit" name="enviar" value="MODIFICAR" />
    </strong></td>
    
<?php if ($autorizacion_ws  > 0){?>
    <td colspan="2" bgcolor="#EDEDED"><div align="center">N° Autorización: <a href="../pacientes/reimprimir.php?nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha_grabacion");?>&&nro_afiliado=<?php print("$nro_afiliado");?>&&modulo=<?php print("$modulo");?>&&usuario=<?php print("$usuario");?>"><?php echo $autorizacion_ws;?></a></div></td>
<?php }else{?>
<td width="72" colspan="2" bgcolor="#EDEDED"><div align="center">N° Autorización: <?php echo $autorizacion_ws;?></div></td>
<?php }?>
  </tr>
   



  <tr>
    <td height="26" bgcolor="#CECECE"><div align="right"><strong>Agregar Pr&aacute;ctica</strong>
      <input type="hidden" name="cod_grabacion" value = "<?php echo $cod_grabacion;?>">
    </div>    </td>
    <td bgcolor="#EDEDED">&nbsp;</td>
    <td colspan="2" bgcolor="#EDEDED">
	 <input type="hidden" name="nro_paciente" value= "<?php echo $nro_paciente;?>" >
	
	<input style="-moz-appearance: -moz-win-browsertabbar-toolbox;"  type="text" name="nro_practica">      <input type="submit" name="Submit" value="AGREGAR PRACTICAS">
      <div align="center"></div></td>
    </tr>
</table>
</form>


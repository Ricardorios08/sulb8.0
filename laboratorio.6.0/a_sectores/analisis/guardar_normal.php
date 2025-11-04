<?php 
include ("../../conexiones/config.inc.php");

 $cod_practica=$_POST["cod_practica"];
  $nro_practica=$_POST["cod_practica"];


$cod_grabacion=$_POST["cod_grabacion"];
$nro_paciente=$_POST["nro_paciente"];


if ($nro_practica == 711){


$densidad=$_POST["densidad"];


$proteinas=$_POST["proteinas"];
$glucosa=$_POST["glucosa"];
$biliares=$_POST["biliares"];
$cetonicos=$_POST["cetonicos"];
$hemoglobina=$_POST["hemoglobina"];
$nitritos=$_POST["nitritos"];

//$epiteliales=$_POST["epiteliales"];

$leucocito=$_POST["leucocito"];
$piocitos=$_POST["piocitos"];
$hematies=$_POST["hematies"];
$cilindros=$_POST["cilindros"];
//$mucus=$_POST["mucus"];
$uratos=$_POST["uratos"];
$observaciones=$_POST["observaciones"];

$otros=$_POST["otros"];

$ph=$_POST["ph"];



$colo=$_POST["color"];
	for ($i=0;$i<count($colo);$i++)    
	{     
	$color = $colo[$i];    
	}

	$aspect=$_POST["aspecto"];
	for ($i=0;$i<count($aspect);$i++)    
	{     
	$aspecto = $aspect[$i];    
	}

	$sediment=$_POST["sedimento"];
	for ($i=0;$i<count($sediment);$i++)    
	{     
	$sedimento = $sediment[$i];    
	}

	$reaccio=$_POST["reaccion"];
	for ($i=0;$i<count($reaccio);$i++)    
	{     
	$reaccion = $reaccio[$i];    
	}



		$epiteliale=$_POST["epiteliales"];
	for ($i=0;$i<count($epiteliale);$i++)    
	{     
	$epiteliales = $epiteliale[$i];    
	}

			$mucu=$_POST["mucus"];
	for ($i=0;$i<count($mucu);$i++)    
	{     
	$mucus = $mucu[$i];    
	}



if ($color == ""){
$sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$color=strtoupper($result11->fields["color"]);
}

if ($aspecto == ""){
$sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$aspecto=strtoupper($result11->fields["aspecto"]);
}

if ($sedimento == ""){
$sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sedimento=strtoupper($result11->fields["sedimento"]);
}

if ($reaccion == ""){
$sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$reaccion=strtoupper($result11->fields["reaccion"]);
}

if ($epiteliales == ""){
$sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$epiteliales=strtoupper($result11->fields["epiteliales"]);
}

if ($mucus == ""){
$sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$mucus=strtoupper($result11->fields["mucus"]);
}


if ($color == ""){$color = "Amarillo";}
if ($aspecto== ""){$aspecto = "Limpido";}
if ($sedimento== ""){$sedimento = "Escaso";}
if ($reaccion== ""){$reaccion= "Acida";}
if ($mucus== ""){$mucus= "Escaso";}
if ($epiteliales== ""){$epiteliales= "Escasas";}








IF ($proteinas == ""){$proteinas = "No contiene";}
IF ($glucosa== ""){$glucosa= "No contiene";}
IF ($biliares== ""){$biliares= "No contiene";}
IF ($cetonicos == ""){$cetonicos = "No contiene";}
IF ($hemoglobina== ""){$hemoglobina = "No contiene";}
IF ($nitritos== ""){$nitritos = "No contiene";}


  $sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

$sql1 = "INSERT INTO detalle_orina (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `densidad`, `color`, `aspecto`, `sedimento`, `reaccion`, `proteinas`, `glucosa`, `biliares`, `cetonicos`, `hemoglobina`, `epiteliales`, `leucocito`, `piocitos`, `hematies`, `cilindros`, `mucus`, `uratos`, `observaciones`) VALUES ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$densidad', '$color', '$aspecto', '$sedimento', '$reaccion', '$proteinas', '$glucosa', '$biliares', '$cetonicos', '$hemoglobina', '$epiteliales', '$leucocito', '$piocitos', '$hematies', '$cilindros', '$mucus', '$uratos', '$observaciones')";
 $result11 = $db->Execute($sql1);
}else{
   $sql11 = "UPDATE detalle_orina SET `otros` = '$otros' , `densidad` = '$densidad', `color` = '$color', `aspecto` = '$aspecto', `sedimento` = '$sedimento', `reaccion` = '$reaccion', `proteinas` = '$proteinas', `glucosa` = '$glucosa', `biliares` = '$biliares', `cetonicos` = '$cetonicos', `hemoglobina` = '$hemoglobina', `epiteliales` = '$epiteliales', `leucocito` = '$leucocito', `piocitos` = '$piocitos', `hematies` = '$hematies', `cilindros` = '$cilindros', `mucus` = '$mucus' , `nitritos` = '$nitritos' , `uratos` = '$uratos', `observaciones` = '$observaciones' , `ph` = '$ph' WHERE `detalle_orina`.`cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);
}









}elseif ($nro_practica == 475){


$hematies1=$_POST["hematies1"];
$hemoglobina=$_POST["hemoglobina"];
$hematocrito=$_POST["hematocrito"];
$reticulocitos=$_POST["reticulocitos"];
$plaquetas=$_POST["plaquetas"];
$mcv=$_POST["mcv"];
$mch=$_POST["mch"];
$mchc=$_POST["mchc"];
$leucocitos=$_POST["leucocitos1"];
$neutro_cayado=$_POST["neutro_cayado"];
$neutro_segmentado=$_POST["neutro_segmentado"];
$eosinofilos=$_POST["eosinofilos"];
$basofilos=$_POST["basofilos"];
$linfocitos=$_POST["linfocitos"];
$monocitos=$_POST["monocitos"];
$carac_plaquetas=$_POST["carac_plaquetas"];
$carac_leucocitos=$_POST["carac_leucocitos"];
$carac_hematies=$_POST["carac_hematies"];
$carac_hematies2=$_POST["carac_hematies2"];

$observaciones=$_POST["observaciones"];
$formula=$_POST["formula"];


if ($carac_plaquetas == ""){$carac_plaquetas = "Normales";}
if ($carac_leucocitos == ""){$carac_leucocitos = "Normales";}
if ($carac_hematies == ""){$carac_hematies = "Normales";}

  $sql11="select * from detalle_hemo where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

    $sql1 = "INSERT INTO detalle_hemo (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `hematies`, `hemoglobina`, `hematocrito`, `reticulocitos`, `plaquetas`, `mcv`, `mch`, `mchc`, `leucocitos`, `neutro_cayado`, `neutro_segmentado`, `eosinofilos`, `basofilos`, `linfocitos`, `monocitos`, `carac_plaquetas`, `carac_leucocitos`, `carac_hematies`, `observaciones`) VALUES ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$hematies1', '$hemoglobina', '$hematocrito', '$reticulocitos', '$plaquetas', '$mcv', '$mch', '$mchc', '$leucocitos', '$neutro_cayado', '$neutro_segmentado', '$eosinofilos', '$basofilos', '$linfocitos', '$monocitos', '$carac_plaquetas', '$carac_leucocitos', '$carac_hematies', '$observaciones')";
 $result11 = $db->Execute($sql1);
}else{
    $sql1 = "UPDATE detalle_hemo SET `hematies` = '$hematies1', `hemoglobina` = '$hemoglobina', `hematocrito` = '$hematocrito', `reticulocitos` = '$reticulocitos', `plaquetas` = '$plaquetas', `mcv` = '$mcv', `mch` = '$mch', `mchc` = '$mchc', `leucocitos` = '$leucocitos', `neutro_cayado` = '$neutro_cayado', `neutro_segmentado` = '$neutro_segmentado', `eosinofilos` = '$eosinofilos', `basofilos` = '$basofilos', `linfocitos` = '$linfocitos', `monocitos` = '$monocitos', `carac_plaquetas` = '$carac_plaquetas', `carac_leucocitos` = '$carac_leucocitos', `carac_hematies` = '$carac_hematies', `observaciones` = '$observaciones' , `formula` = '$formula' , `carac_hematies2` = '$carac_hematies2' WHERE `detalle_hemo`.`cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql1);
}

}elseif ($nro_practica == 911){

$muestra=$_POST["muestra"];

$colo=$_POST["color"];
	for ($i=0;$i<count($colo);$i++)    
	{     
	$color = $colo[$i];    
	}

	$aspect=$_POST["aspecto"];
	for ($i=0;$i<count($aspect);$i++)    
	{     
	$aspecto = $aspect[$i];    
	}

	$sediment=$_POST["sedimento"];
	for ($i=0;$i<count($sediment);$i++)    
	{     
	$sedimento = $sediment[$i];    
	}

	$reaccio=$_POST["reaccion"];
	for ($i=0;$i<count($reaccio);$i++)    
	{     
	$reaccion = $reaccio[$i];    
	}


if ($color == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$color=strtoupper($result11->fields["color"]);
}

if ($aspecto == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$aspecto=strtoupper($result11->fields["aspecto"]);
}

if ($sedimento == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sedimento=strtoupper($result11->fields["sedimento"]);
}

if ($reaccion == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$reaccion=strtoupper($result11->fields["reaccion"]);
}



$en_fresco=$_POST["en_fresco"];
$gramm=$_POST["gramm"];
$cultivo=$_POST["cultivo"];
$recuento=$_POST["recuento"];
$densidad=$_POST["densidad"];

$sensible=$_POST["sensible1"];for ($i=0;$i<count($sensible);$i++){$sensible1 = $sensible[$i];}
$sensible=$_POST["sensible2"];for ($i=0;$i<count($sensible);$i++){$sensible2 = $sensible[$i];}
$sensible=$_POST["sensible3"];for ($i=0;$i<count($sensible);$i++){$sensible3 = $sensible[$i];}
$sensible=$_POST["sensible4"];for ($i=0;$i<count($sensible);$i++){$sensible4 = $sensible[$i];}
$sensible=$_POST["sensible5"];for ($i=0;$i<count($sensible);$i++){$sensible5 = $sensible[$i];}
 $sensible=$_POST["sensible6"];for ($i=0;$i<count($sensible);$i++){$sensible6 = $sensible[$i];}


 
if ($sensible1 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible1=strtoupper($result11->fields["sensible1"]);
}

if ($sensible2 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible2=strtoupper($result11->fields["sensible2"]);
}

if ($sensible3 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible3=strtoupper($result11->fields["sensible3"]);
}

if ($sensible4 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible4=strtoupper($result11->fields["sensible4"]);
}

if ($sensible5 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible5=strtoupper($result11->fields["sensible5"]);
}

if ($sensible6 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible6=strtoupper($result11->fields["sensible6"]);
}




$med_sensible=$_POST["med_sensible1"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible1 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible2"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible2 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible3"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible3 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible4"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible4 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible5"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible5 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible6"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible6 = $med_sensible[$i];}


if ($med_sensible1 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible1=strtoupper($result11->fields["med_sensible1"]);
}

if ($med_sensible2 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible2=strtoupper($result11->fields["med_sensible2"]);
}

if ($med_sensible3 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible3=strtoupper($result11->fields["med_sensible3"]);
}

if ($med_sensible4 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible4=strtoupper($result11->fields["med_sensible4"]);
}

if ($med_sensible5 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible5=strtoupper($result11->fields["med_sensible5"]);
}

if ($med_sensible6 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible6=strtoupper($result11->fields["med_sensible6"]);
}




$resistente=$_POST["resistente1"];for ($i=0;$i<count($resistente);$i++){$resistente1 = $resistente[$i];}
$resistente=$_POST["resistente2"];for ($i=0;$i<count($resistente);$i++){$resistente2 = $resistente[$i];}
$resistente=$_POST["resistente3"];for ($i=0;$i<count($resistente);$i++){$resistente3 = $resistente[$i];}
$resistente=$_POST["resistente4"];for ($i=0;$i<count($resistente);$i++){$resistente4 = $resistente[$i];}
$resistente=$_POST["resistente5"];for ($i=0;$i<count($resistente);$i++){$resistente5 = $resistente[$i];}
$resistente=$_POST["resistente6"];for ($i=0;$i<count($resistente);$i++){$resistente6 = $resistente[$i];}

if ($resistente1 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente1=strtoupper($result11->fields["resistente1"]);
}

if ($resistente2 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente2=strtoupper($result11->fields["resistente2"]);
}

if ($med_sensible3 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible3=strtoupper($result11->fields["med_sensible3"]);
}

if ($resistente4 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente4=strtoupper($result11->fields["resistente4"]);
}

if ($resistente5 == ""){
$sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente5=strtoupper($result11->fields["resistente5"]);
}

if ($resistente6 == ""){
$sql11="select * from resistente6 where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente6=strtoupper($result11->fields["resistente6"]);
}




$observaciones=$_POST["observaciones"];

$en_fresco1=$_POST["en_fresco1"];
$potencia=$_POST["potencia"];

if ($sensible1 == "Vacio"){$sensible1 = "";}
if ($sensible2 == "Vacio"){$sensible2 = "";}
if ($sensible3 == "Vacio"){$sensible3 = "";}
if ($sensible4 == "Vacio"){$sensible4 = "";}
if ($sensible5 == "Vacio"){$sensible5 = "";}
if ($sensible6 == "Vacio"){$sensible6 = "";}


if ($med_sensible1 == "Vacio"){$med_sensible1 = "";}
if ($med_sensible2 == "Vacio"){$med_sensible2 = "";}
if ($med_sensible3 == "Vacio"){$med_sensible3 = "";}
if ($med_sensible4 == "Vacio"){$med_sensible4 = "";}
if ($med_sensible5 == "Vacio"){$med_sensible5 = "";}
if ($med_sensible6 == "Vacio"){$med_sensible6 = "";}

if ($resistente1 == "Vacio"){$resistente1 = "";}
if ($resistente2 == "Vacio"){$resistente2 = "";}
if ($resistente3 == "Vacio"){$resistente3 = "";}
if ($resistente4 == "Vacio"){$resistente4 = "";}
if ($resistente5 == "Vacio"){$resistente5 = "";}
if ($resistente6 == "Vacio"){$resistente6 = "";}


 $sql11="select * from `detalle_urocultivo` where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

 $sql1 = "INSERT INTO `detalle_urocultivo` (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `muestra`, `color`, `aspecto`, `sedimento`, `reaccion`, `en_fresco`, `gramm`, `cultivo`, `recuento`, `sensible1`, `sensible2`, `sensible3`, `sensible4`, `sensible5`, `sensible6`, `sensible7`, `med_sensible1`, `med_sensible2`, `med_sensible3`, `med_sensible4`, `med_sensible5`, `med_sensible6`, `med_sensible7`, `resistente1`, `resistente2`, `resistente3`, `resistente4`, `resistente5`, `resistente6`, `resistente7`, `observaciones` , `en_fresco1` , `potencia` , `densidad`) VALUES ('$cod_grabacion', '$nro_os', '$nro_paciente', '$nro_orden', '$nro_practica', '$muestra', '$color', '$aspecto', '$sedimento', '$reaccion', '$en_fresco', '$gramm', '$cultivo', '$recuento', '$sensible1', '$sensible2', '$sensible3', '$sensible4', '$sensible5', '$sensible6', '$sensible7', '$med_sensible1', '$med_sensible2', '$med_sensible3', '$med_sensible4', '$med_sensible5', '$med_sensible6', '$med_sensible7', '$resistente1', '$resistente2', '$resistente3', '$resistente4', '$resistente5', '$resistente6', '$resistente7', '$observaciones' , '$en_fresco1' , '$potencia' , '$densidad')";
 $result11 = $db->Execute($sql1);
}else{
   $sql11 = "UPDATE `detalle_urocultivo` SET `muestra` = '$muestra', `color` = '$color', `aspecto` = '$aspecto', `sedimento` = '$sedimento', `reaccion` = '$reaccion', `en_fresco` = '$en_fresco', `gramm` = '$gramm', `cultivo` = '$cultivo'  , `recuento` = '$recuento' , `sensible1` = '$sensible1'  , `sensible2` = '$sensible2' , `sensible3` = '$sensible3' , `sensible4` = '$sensible4' , `sensible5` = '$sensible5' , `sensible6` = '$sensible6' , `med_sensible1` = '$med_sensible1'  , `med_sensible2` = '$med_sensible2' , `med_sensible3` = '$med_sensible3' , `med_sensible4` = '$med_sensible4' , `med_sensible5` = '$med_sensible5' , `med_sensible6` = '$med_sensible6' , `resistente1` = '$resistente1'  , `resistente2` = '$resistente2' , `resistente3` = '$resistente3' , `resistente4` = '$resistente4' , `resistente5` = '$resistente5' , `resistente6` = '$resistente6' , `observaciones` = '$observaciones' , `potencia` = '$potencia'  , `en_fresco1` = '$en_fresco1' , `densidad` = '$densidad'  WHERE `cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);
}


}elseif ($nro_practica == 764){
$albumina=$_POST["albumina"];
$alfa1=$_POST["alfa_1"];
$alfa2=$_POST["alfa_2"];
$beta=$_POST["beta"];
$beta2=$_POST["beta2"];
$gamma=$_POST["gamma"];
$relacion_ag=$_POST["relacion_ag"];
$proteinas_totales=$_POST["proteinas_totales"];
$observaciones=$_POST["observaciones"];
$observaciones1=$_POST["observaciones1"];
$globulina=$_POST["globulina"];

 $uni_globulina=$_POST["uni_globulina"];
 $uni_albumina=$_POST["uni_albumina"];
 $uni_alfa1=$_POST["uni_alfa1"];
 $uni_alfa2=$_POST["uni_alfa2"];
$uni_beta=$_POST["uni_beta"];
$uni_beta2=$_POST["uni_beta2"];
$uni_gamma=$_POST["uni_gamma"];
$uni_relacion=$_POST["uni_relacion"];
$uni_totales=$_POST["uni_totales"];
 

 $sql11="select * from detalle_proteino where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

 $sql = "INSERT INTO detalle_proteino (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `albumina`, `alfa1`, `alfa2`, `beta`, `gamma`, `relacion_ag`, `proteinas_totales`, `observaciones` , `globulina` , `uni_albumina` , `uni_alfa1` , `uni_alfa2` , `uni_beta` , `uni_gamma` , `uni_relacion` , `uni_totales`, `observaciones1` , `uni_beta2` , `beta2`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$albumina', '$alfa1', '$alfa2', '$beta', '$gamma', '$relacion_ag', '$proteinas_totales', '$observaciones' ,  '$globulina' ,  '$uni_albumina' ,  '$uni_alfa1' ,  '$uni_alfa2' ,  '$uni_beta' ,  '$uni_gamma' ,  '$uni_relacion' ,  '$uni_totales' , '$observaciones1' , '$uni_beta2' , '$beta2')";
 $result11 = $db->Execute($sql1);
}else{
  $sql11 = "UPDATE detalle_proteino SET `albumina` = '$albumina', `alfa1` = '$alfa1', `alfa2` = '$alfa2', `beta` = '$beta', `beta2` = '$beta2',`gamma` = '$gamma', `relacion_ag` = '$relacion_ag', `proteinas_totales` = '$proteinas_totales', `observaciones` = '$observaciones' , `globulina` = '$globulina' , `uni_albumina` = '$uni_albumina'  , `uni_globulina` = '$uni_globulina' , `uni_alfa1` = '$uni_alfa1', `uni_alfa2` = '$uni_alfa2'  ,`uni_beta` = '$uni_beta' , `uni_beta2` = '$uni_beta2' , `uni_gamma` = '$uni_gamma' , `uni_relacion` = '$uni_relacion'  ,`uni_totales` = '$uni_totales'  , `observaciones1` = '$observaciones1'  WHERE `cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);

}

}elseif ($nro_practica == 187){
$celulas_epiteliales=$_POST["celulas_epiteliales"];
$leucocitos=$_POST["leucocitos"];
$piocitos=$_POST["piocitos"];
$hematies=$_POST["hematies"];
$mucus=$_POST["mucus"];
$mucus1=$_POST["mucus1"];
$mucus2=$_POST["mucus2"];
$nicolle=$_POST["nicolle"];
$nicolle1=$_POST["nicolle1"];
$nicolle2=$_POST["nicolle2"];

 $cultivo=$_POST["cultivo"];
 $cultivo1=$_POST["cultivo1"];
 $cultivo2=$_POST["cultivo2"];

 

 $sql11="select * from detalle_coprocultivo where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

 $sql1 = "INSERT INTO `detalle_coprocultivo` (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `celulas_epiteliales`, `leucocitos`, `piocitos`, `hematies`, `mucus`, `mucus1`, `mucus2`, `nicolle`, `nicolle1`, `nicolle2`, `cultivo`, `cultivo1`, `cultivo2`) VALUES ('$cod_grabacion', '$nro_os', '$nro_paciente', '$nro_orden', '$nro_practica', '$celulas_epiteliales', '$leucocitos', '$piocitos', '$hematies', '$mucus', '$mucus1', '$mucus2', '$nicolle', '$nicolle1', '$nicolle2', '$cultivo', '$cultivo1', '$cultivo2')";
 $result11 = $db->Execute($sql1);

}else{

   $sql11 = "UPDATE `detalle_coprocultivo` SET `celulas_epiteliales` = '$celulas_epiteliales', `leucocitos` = '$leucocitos', `piocitos` = '$piocitos', `hematies` = '$hematies', `mucus` = '$mucus', `mucus1` = '$mucus1', `mucus2` = '$mucus2', `nicolle` = '$nicolle', `nicolle1` = '$nicolle1', `nicolle2` = '$nicolle1', `cultivo` = '$cultivo', `cultivo1` = '$cultivo1', `cultivo2` = '$cultivo2' where `cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);

}
}elseif ($nro_practica == 953){
$flagelares=$_POST["flagelares"];
$somatico=$_POST["somatico"];
$paratyphi_a=$_POST["paratyphi_a"];
$paratyphi_b=$_POST["paratyphi_b"];
 $observaciones=$_POST["observaciones"];
  
if ($flagelares == ""){$flagelares = "NO REACTIVO";}
if ($somatico == ""){$somatico = "NO REACTIVO";}
if ($paratyphi_a == ""){$paratyphi_a = "NO REACTIVO";}
if ($paratyphi_b == ""){$paratyphi_b = "NO REACTIVO";}


 $sql11="select * from detalle_widal where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){
 

 $sql1 = "INSERT INTO detalle_widal (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `flagelares`, `somatico`, `paratyphi_a`, `paratyphi_b`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$flagelares', '$somatico', '$paratyphi_a', '$paratyphi_b', '$observaciones')";
 $result11 = $db->Execute($sql1);
}else{
   $sql11 = "UPDATE detalle_widal SET `flagelares` = '$flagelares', `somatico` = '$somatico', `paratyphi_a` = '$paratyphi_a', `paratyphi_b` = '$paratyphi_b' , `observaciones` = '$observaciones'   WHERE `cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);

}

}elseif ($nro_practica == 186){
$salino=$_POST["salino"];
$albuminoso=$_POST["albuminoso"];
$coombs=$_POST["coombs"];
 
 $observaciones=$_POST["observaciones"];
  
if ($salino == ""){$salino = "NEGATIVO";}
if ($albuminoso == ""){$albuminoso = "NEGATIVO";}
if ($coombs == ""){$coombs = "NEGATIVO";}
 


 $sql11="select * from detalle_coombs where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){
 

  $sql1 = "INSERT INTO detalle_coombs (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `salino`, `albuminoso`, `coombs` , `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$salino', '$albuminoso', '$coombs', '$observaciones')";
 $result11 = $db->Execute($sql1);
}else{
    $sql11 = "UPDATE detalle_coombs SET `salino` = '$salino', `albuminoso` = '$albuminoso', `coombs` = '$coombs' , `observaciones` = '$observaciones'   WHERE `cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);

}


}elseif ($nro_practica == 413){




$basal=$_POST["basal"];
$basal_mg=$_POST["basal_mg"];
$a30=$_POST["a30"];
$a30mg=$_POST["a30mg"];
$a60=$_POST["a60"];
$a60mg=$_POST["a60mg"];
$a120=$_POST["a120"];
$a120mg=$_POST["a120mg"];
$a180=$_POST["a180"];
$a180mg=$_POST["a180mg"];



 

$sql11="select * from detalle_curva where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

 $sql = "INSERT INTO detalle_curva (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `basal`, `a30`, `a60`, `a120`, `a180`, `basal_mg`, `a30mg`, `a60mg`, `a120mg`, `a180mg`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' ,  '$basal', '$a30', '$a60', '$a120', '$a180', '$basal_mg', '$a30mg', '$a60mg', '$a120mg', '$a180mg', '$observaciones')";
 $result11 = $db->Execute($sql);
}else{
 $sql11 = "UPDATE detalle_curva SET `basal` = '$basal', `a30` = '$a30', `a60` = '$a60', `a120` = '$a120', `a180` = '$a180', `basal_mg` = '$basal_mg', `a30mg` = '$a30mg', `a60mg` = '$a60mg', `a120mg` = '$a120mg', `a180mg` = '$a180mg' WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);
}

}elseif ($nro_practica == 4858){

$volumen=$_REQUEST["volumen"];
$aspecto=$_REQUEST["aspecto"];
$viscocidad=$_REQUEST["viscocidad"];
$reaccion=$_REQUEST["reaccion"];
$ph=$_REQUEST["ph"];
$licuacion=$_REQUEST["licuacion"];
$directo=$_REQUEST["directo"];
$citomorfologico=$_REQUEST["citomorfologico"];
$espermios_ml=$_REQUEST["espermios_ml"];
$espermios_vol_eyaculado=$_REQUEST["espermios_vol_eyaculado"];
$espermios_ovales=$_REQUEST["espermios_ovales"];
$megaloespermas=$_REQUEST["megaloespermas"];
$piriformes=$_REQUEST["piriformes"];
$microespermas=$_REQUEST["microespermas"];
$celulas_duplicadas=$_REQUEST["celulas_duplicadas"];
$amorfo=$_REQUEST["amorfo"];
$leucocitos=$_REQUEST["leucocitos"];
$piocitos=$_REQUEST["piocitos"];
$celulas_planas=$_REQUEST["celulas_planas"];
$conglomerado_espermios=$_REQUEST["conglomerado_espermios"];
$motilidad=$_REQUEST["motilidad"];
$formas_moviles=$_REQUEST["formas_moviles"];
$formas_inmoviles=$_REQUEST["formas_inmoviles"];
$tipo_movilidad=$_REQUEST["tipo_movilidad"];
$desplazamiento_rapido=$_REQUEST["desplazamiento_rapido"];
$desplazamiento_lento=$_REQUEST["desplazamiento_lento"];
$desplazamiento_muy_lento=$_REQUEST["desplazamiento_muy_lento"];
$eosina_negativa=$_REQUEST["eosina_negativa"];
$eosina_positiva=$_REQUEST["eosina_positiva"];
$metileno=$_REQUEST["metileno"];
$fructosa=$_REQUEST["fructosa"];
$citrico=$_REQUEST["citrico"];
$ascorbico=$_REQUEST["ascorbico"];
$ascorbicos_analogos=$_REQUEST["ascorbicos_analogos"];
$analogos=$_REQUEST["analogos"];
$real=$_REQUEST["real"];
$fosfatasa=$_REQUEST["fosfatasa"];
$glicerilfosforilcolina=$_REQUEST["glicerilfosforilcolina"];
$otros_elementos=$_REQUEST["otros_elementos"];

$sql11="select * from detalle_espermo where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

  $sql = "INSERT INTO `detalle_espermo` (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `volumen`, `aspecto`, `viscocidad`, `reaccion`, `ph`, `licuacion`, `directo`, `citomorfologico`, `espermios_ml`, `espermios_vol_eyaculado`, `espermios_ovales`, `megaloespermas`, `piriformes`, `microespermas`, `celulas_duplicadas`, `amorfo`, `leucocitos`, `piocitos`, `celulas_planas`, `conglomerado_espermios`, `motilidad`, `formas_moviles`, `formas_inmoviles`, `tipo_movilidad`, `desplazamiento_rapido`, `desplazamiento_lento`, `desplazamiento_muy_lento`, `eosina_negativa`, `eosina_positiva`, `metileno`, `fructosa`, `citrico`, `ascorbico`, `ascorbicos_analogos`, `analogos`, `real`, `fosfatasa`, `glicerilfosforilcolina` , `otros_elementos`) VALUES ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$volumen', '$aspecto', '$viscocidad', '$reaccion', '$ph', '$licuacion', '$directo', '$citomorfologico', '$espermios_ml', '$espermios_vol_eyaculado', '$espermios_ovales', '$megaloespermas', '$piriformes', '$microespermas', '$celulas_duplicadas', '$amorfo', '$leucocitos', '$piocitos', '$celulas_planas', '$conglomerado_espermios', '$motilidad', '$formas_moviles', '$formas_inmoviles', '$tipo_movilidad', '$desplazamiento_rapido', '$desplazamiento_lento', '$desplazamiento_muy_lento', '$eosina_negativa', '$eosina_positiva', '$metileno', '$fructosa', '$citrico', '$ascorbico', '$ascorbicos_analogos', '$analogos', '$real', '$fosfatasa', '$glicerilfosforilcolina' , '$otros_elementos')";



 $result11 = $db->Execute($sql);
}else{
  $sql = "UPDATE detalle_espermo SET  `volumen` = '$volumen',  `viscocidad` = '$viscocidad',  `reaccion` = '$reaccion' , `ph` = '$ph',  `licuacion` = '$licuacion',  `directo` = '$directo',  `citomorfologico` = '$citomorfologico',  `espermios_ml` = '$espermios_ml' , `espermios_vol_eyaculado` = '$espermios_vol_eyaculado',  `espermios_ovales` = '$espermios_ovales',  `megaloespermas` = '$megaloespermas',  `piriformes` = '$piriformes',  `microespermas` = '$microespermas' , `celulas_duplicadas` = '$celulas_duplicadas',  `amorfo` = '$amorfo',  `desplazamiento_lento` = '$desplazamiento_lento',  `desplazamiento_muy_lento` = '$desplazamiento_muy_lento' , `eosina_negativa` = '$eosina_negativa',  `eosina_positiva` = '$eosina_positiva',  `metileno` = '$metileno',  `fructosa` = '$fructosa',  `citrico` = '$citrico' , `ascorbico` = '$ascorbico',  `ascorbicos_analogos` = '$ascorbicos_analogos',  `analogos` = '$analogos', `real` = '$real',  `fosfatasa` = '$fosfatasa' , `glicerilfosforilcolina` = '$glicerilfosforilcolina',  `leucocitos` = '$leucocitos',  `piocitos` = '$piocitos',  `celulas_planas` = '$celulas_planas' ,  `conglomerado_espermios` = '$conglomerado_espermios',  `formas_moviles` = '$formas_moviles',  `formas_inmoviles` = '$formas_inmoviles',  `tipo_movilidad` = '$tipo_movilidad',  `desplazamiento_rapido` = '$desplazamiento_rapido' , `motilidad` = '$motilidad'  , `otros_elementos` = '$otros_elementos' WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql);
}

}elseif ($nro_practica == 298){

$color=$_REQUEST["color"];
$grumos=$_REQUEST["grumos"];
$viscocidad=$_REQUEST["viscocidad"];
$volumen=$_REQUEST["volumen"];
$ph=$_REQUEST["ph"];

$espermatozoides=$_REQUEST["espermatozoides"];
$celulas=$_REQUEST["celulas"];
$leucocitos=$_REQUEST["leucocitos"];
$piocitos=$_REQUEST["piocitos"];
$hematies=$_REQUEST["hematies"];

$nro_espermatozoides=$_REQUEST["nro_espermatozoides"];

$grado_a=$_REQUEST["grado_a"];
$grado_b=$_REQUEST["grado_b"];
$grado_c=$_REQUEST["grado_c"];
$grado_d=$_REQUEST["grado_d"];

$normales=$_REQUEST["normales"];
$anomalias_cabeza=$_REQUEST["anomalias_cabeza"];
$anomalias_segmento=$_REQUEST["anomalias_segmento"];
$anomalias_cola=$_REQUEST["anomalias_cola"];




$sql11="select * from detalle_espermograma where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

 $sql = "INSERT INTO `detalle_espermograma` (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `color`, `grumos`, `viscocidad`, `volumen`, `ph`  ,`espermatozoides`, `celulas`, `leucocitos`, `piocitos`, `hematies`, `nro_espermatozoides`, `grado_a`, `grado_b`, `grado_c`, `grado_d`, `normales`, `anomalias_cabeza`, `anomalias_segmentado`, `anomalias_cola`) VALUES ('$cod_grabacion', '$nro_os', '$nro_paciente', '$nro_orden', '$nro_practica', '$color', '$grumos', '$viscocidad', '$volumen', '$ph' , '$espermatozoides', '$celulas', '$leucocitos', '$piocitos', '$hematies', '$nro_espermatozoides', '$grado_a', '$grado_b', '$grado_c', '$grado_d', '$normales', '$anomalias_cabeza', '$anomalias_segmento', '$anomalias_cola')";




 $result11 = $db->Execute($sql);
}else{
  $sql = "UPDATE detalle_espermograma SET  `color` = '$color',  `grumos` = '$grumos',  `viscocidad` = '$viscocidad' , `volumen` = '$volumen',  `ph` = '$ph',  `espermatozoides` = '$espermatozoides',  `celulas` = '$celulas',  `piocitos` = '$piocitos' , `hematies` = '$hematies',  `nro_espermatozoides` = '$nro_espermatozoides',  `grado_a` = '$grado_a',  `grado_b` = '$grado_b',  `grado_c` = '$grado_c' , `grado_d` = '$grado_d',  `normales` = '$normales',  `anomalias_cabeza` = '$anomalias_cabeza',  `anomalias_segmentado` = '$anomalias_segmento' , `anomalias_cola` = '$anomalias_cola'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql);
}

}elseif ($nro_practica == 110){

$total=$_POST["total"];
$directa=$_POST["directa"];
$indirecta=$_POST["indirecta"];



 

$sql11="select * from detalle_bilirrubina where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

 $sql = "INSERT INTO detalle_bilirrubina (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `total`, `directa`, `indirecta`, `observaciones`
) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$total', '$directa', '$indirecta', '$observaciones')";
 $result11 = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_bilirrubina SET `directa` = '$directa', `indirecta` = '$indirecta', `total` = '$total'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql);
}


}elseif ($nro_practica == 13){

$albuminoso=$_POST["albuminoso"];
$salino=$_POST["salino"];



 

$sql11="select * from detalle_aglutininas where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){
 $sql = "INSERT INTO detalle_aglutininas (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `salino`, `albuminoso`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$salino', '$albuminoso', '$observaciones')";
 $result11 = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_aglutininas SET `albuminoso` = '$albuminoso', `salino` = '$salino'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql);
}

}elseif ($nro_practica == 546){

$natremia=$_POST["natremia"];
$kalemia=$_POST["kalemia"];
$cloremia=$_POST["cloremia"];


$sql11="select * from detalle_iono where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){
 $sql = "INSERT INTO detalle_iono (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `natremia`, `kalemia`, `cloremia`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$natremia', '$cloremia', '$kalemia' , '$observaciones')";
 $result11 = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_iono SET `natremia` = '$natremia', `kalemia` = '$kalemia' , `cloremia` = '$cloremia'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql);
}


}elseif ($nro_practica == 193){

$creatinemia=$_POST["creatinemia"];
$creatinuria=$_POST["creatinuria"];
$diuresis=$_POST["diuresis"];
$sup_corporal=$_POST["sup_corporal"];
$clearence=$_POST["clearence"];
$volumen=$_POST["volumen"];

 $sql11="select * from detalle_clearence where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$cod=$result11->fields["cod_grabacion"];



if ($cod == ""){
 $sql = "INSERT INTO detalle_clearence (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `creatinemia`, `creatinuria`, `diuresis`, `sup_corporal`, `clearence`, `observaciones` , `volumen`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$creatinemia', '$creatinuria', '$diuresis' , '$sup_corporal' , '$clearence' , '' , '$volumen')";
 $result = $db->Execute($sql);


}else{

  $sql = "UPDATE detalle_clearence SET `creatinemia` = '$creatinemia', `creatinuria` = '$creatinuria' , `diuresis` = '$diuresis' , `sup_corporal` = '$sup_corporal'  , `clearence` = '$clearence'  , `volumen` = '$volumen' WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}







}elseif ($nro_practica == 481){

$aspartato=$_POST["aspartato"];
$alanina=$_POST["alanina"];
$fosfatasa=$_POST["fosfatasa"];
$total=$_POST["total"];
$directa=$_POST["directa"];
$indirecta=$_POST["indirecta"];

 $sql11="select * from detalle_hepatograma where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_hepatograma (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `aspartato`, `alanina`, `fosfatasa`, `total`, `directa`, `indirecta`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$aspartato', '$alanina', '$fosfatasa' , '$total' , '$directa', '$indirecta' , '$observaciones')";
mysql_query($sql);


}else{
 $sql = "UPDATE detalle_hepatograma SET `aspartato` = '$aspartato', `alanina` = '$alanina' , `fosfatasa` = '$fosfatasa' , `directa` = '$directa', `indirecta` = '$indirecta', `total` = '$total'     WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 2734){

$enzima=$_POST["enzima"];
$elisa=$_POST["elisa"];
$razon_porcentual=$_POST["razon_porcentual"];


$sql11="select * from detalle_antigeno where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_antigeno (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `enzima`, `elisa`, `razon_porcentual`, `observaciones`) VALUES  ('$idgenerado' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$enzima', '$elisa', '$razon_porcentual' , '$observaciones' )";
 $result = $db->Execute($sql);

}else{
 $sql = "UPDATE detalle_antigeno SET `enzima` = '$enzima', `elisa` = '$elisa' , `razon_porcentual` = '$razon_porcentual' WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}






}elseif ($nro_practica == 136){

$diuresis=$_POST["diuresis"];
$valor_hallado=$_POST["valor_hallado"];

$sql11="select * from detalle_calcio where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
  $sql = "INSERT INTO detalle_calcio (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`,  `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$diuresis', '$valor_hallado', '$observaciones' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_calcio SET `diuresis` = '$diuresis', `valor_hallado` = '$valor_hallado'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}


}elseif ($nro_practica == 363){

	$diuresis=$_POST["diuresis"];
$valor_hallado=$_POST["valor_hallado"];


$sql11="select * from detalle_fosforo where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_fosforo (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$diuresis', '$valor_hallado', '$observaciones' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_fosforo SET `diuresis` = '$diuresis', `valor_hallado` = '$valor_hallado'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}


 


 
}elseif ($nro_practica == 654){

	$diuresis=$_POST["diuresis"];
$valor_hallado=$_POST["valor_hallado"];



$sql = "UPDATE detalle_magnesio SET `diuresis` = '$diuresis', `valor_hallado` = '$valor_hallado'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);

 }elseif ($nro_practica == 767){
	$diuresis=$_POST["diuresis"];
$valor_hallado=$_POST["valor_hallado"];

 $sql11="select * from detalle_proteinura where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$cod=$result11->fields["cod_grabacion"];



if ($cod == ""){
 $sql = "INSERT INTO detalle_proteinura (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$diuresis', '$valor_hallado', '' )";
mysql_query($sql);


}else{
$sql = "UPDATE detalle_proteinura SET `diuresis` = '$diuresis', `valor_hallado` = '$valor_hallado'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

 }elseif ($nro_practica == 1130){
	$diuresis=$_POST["diuresis"];
$valor_hallado=$_POST["valor_hallado"];
$valor_hallado2=$_POST["valor_hallado2"];


 $sql11="select * from detalle_microalbuminuria where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$cod=$result11->fields["cod_grabacion"];



if ($cod == ""){
  $sql = "INSERT INTO detalle_microalbuminuria (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`, `observaciones` , `valor_hallado2`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$diuresis', '$valor_hallado', '' , '$valor_hallado2')";
mysql_query($sql);


}else{
 $sql = "UPDATE detalle_microalbuminuria SET `diuresis` = '$diuresis', `valor_hallado` = '$valor_hallado' , `valor_hallado2` = '$valor_hallado2'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 736){
	$metodo_macro=$_POST["metodo_macro"];
	$resultado_macro=$_POST["resultado_macro"];
	$metodo_micro=$_POST["metodo_micro"];
	$resultado_micro=$_POST["resultado_micro"];
	$resultado_micro1=$_POST["resultado_micro1"];
	$observaciones=$_POST["observaciones"];

if ($metodo_macro == ''){
$metodo_macro = "En el material remitido no se observan formas parásitas superiores ni Helmintos.";
}


if ($metodo_micro == ''){
$metodo_micro = "En el material remitido no se observan formas  vegetativas, huevos, ni quistes.";
}


if ($resultado_micro == ''){
//$resultado_micro = "Enriquecimiento: En el material remitido no se observan huevos, ni quistes.";
}




 $sql11="select * from detalle_parasitologico where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$cod=$result11->fields["cod_grabacion"];



if ($cod == ""){
  $sql = "INSERT INTO detalle_parasitologico (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `metodo_macro`, `resultado_macro`, `metodo_micro`, `resultado_micro`, `resultado_micro1`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$metodo_macro', '$resultado_macro', '$metodo_micro'  , '$resultado_micro' , '$resultado_micro1' , '$observaciones'   )";
mysql_query($sql);



}else{
 $sql = "UPDATE detalle_parasitologico SET `metodo_macro` = '$metodo_macro', `resultado_macro` = '$resultado_macro' , `metodo_micro` = '$metodo_micro'  , `resultado_micro` = '$resultado_micro'  , `resultado_micro1` = '$resultado_micro1'  , `observaciones` = '$observaciones'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}


}elseif ($nro_practica == 35){

$sensible=$_POST["sensible1"];for ($i=0;$i<count($sensible);$i++){$sensible1 = $sensible[$i];}
$sensible=$_POST["sensible2"];for ($i=0;$i<count($sensible);$i++){$sensible2 = $sensible[$i];}
$sensible=$_POST["sensible3"];for ($i=0;$i<count($sensible);$i++){$sensible3 = $sensible[$i];}
$sensible=$_POST["sensible4"];for ($i=0;$i<count($sensible);$i++){$sensible4 = $sensible[$i];}
$sensible=$_POST["sensible5"];for ($i=0;$i<count($sensible);$i++){$sensible5 = $sensible[$i];}
 $sensible=$_POST["sensible6"];for ($i=0;$i<count($sensible);$i++){$sensible6 = $sensible[$i];}


 
if ($sensible1 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible1=strtoupper($result11->fields["sensible1"]);
}

if ($sensible2 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible2=strtoupper($result11->fields["sensible2"]);
}

if ($sensible3 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible3=strtoupper($result11->fields["sensible3"]);
}

if ($sensible4 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible4=strtoupper($result11->fields["sensible4"]);
}

if ($sensible5 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible5=strtoupper($result11->fields["sensible5"]);
}

if ($sensible6 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$sensible6=strtoupper($result11->fields["sensible6"]);
}




$med_sensible=$_POST["med_sensible1"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible1 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible2"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible2 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible3"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible3 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible4"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible4 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible5"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible5 = $med_sensible[$i];}
$med_sensible=$_POST["med_sensible6"];for ($i=0;$i<count($med_sensible);$i++){$med_sensible6 = $med_sensible[$i];}


if ($med_sensible1 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible1=strtoupper($result11->fields["med_sensible1"]);
}

if ($med_sensible2 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible2=strtoupper($result11->fields["med_sensible2"]);
}

if ($med_sensible3 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible3=strtoupper($result11->fields["med_sensible3"]);
}

if ($med_sensible4 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible4=strtoupper($result11->fields["med_sensible4"]);
}

if ($med_sensible5 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible5=strtoupper($result11->fields["med_sensible5"]);
}

if ($med_sensible6 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible6=strtoupper($result11->fields["med_sensible6"]);
}




$resistente=$_POST["resistente1"];for ($i=0;$i<count($resistente);$i++){$resistente1 = $resistente[$i];}
$resistente=$_POST["resistente2"];for ($i=0;$i<count($resistente);$i++){$resistente2 = $resistente[$i];}
$resistente=$_POST["resistente3"];for ($i=0;$i<count($resistente);$i++){$resistente3 = $resistente[$i];}
$resistente=$_POST["resistente4"];for ($i=0;$i<count($resistente);$i++){$resistente4 = $resistente[$i];}
$resistente=$_POST["resistente5"];for ($i=0;$i<count($resistente);$i++){$resistente5 = $resistente[$i];}
$resistente=$_POST["resistente6"];for ($i=0;$i<count($resistente);$i++){$resistente6 = $resistente[$i];}

if ($resistente1 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente1=strtoupper($result11->fields["resistente1"]);
}

if ($resistente2 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente2=strtoupper($result11->fields["resistente2"]);
}

if ($med_sensible3 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$med_sensible3=strtoupper($result11->fields["med_sensible3"]);
}

if ($resistente4 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente4=strtoupper($result11->fields["resistente4"]);
}

if ($resistente5 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente5=strtoupper($result11->fields["resistente5"]);
}

if ($resistente6 == ""){
$sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);
$resistente6=strtoupper($result11->fields["resistente6"]);
}




$observaciones=$_POST["observaciones"];

$en_fresco1=$_POST["en_fresco1"];
$potencia=$_POST["potencia"];

if ($sensible1 == "Vacio"){$sensible1 = "";}
if ($sensible2 == "Vacio"){$sensible2 = "";}
if ($sensible3 == "Vacio"){$sensible3 = "";}
if ($sensible4 == "Vacio"){$sensible4 = "";}
if ($sensible5 == "Vacio"){$sensible5 = "";}
if ($sensible6 == "Vacio"){$sensible6 = "";}


if ($med_sensible1 == "Vacio"){$med_sensible1 = "";}
if ($med_sensible2 == "Vacio"){$med_sensible2 = "";}
if ($med_sensible3 == "Vacio"){$med_sensible3 = "";}
if ($med_sensible4 == "Vacio"){$med_sensible4 = "";}
if ($med_sensible5 == "Vacio"){$med_sensible5 = "";}
if ($med_sensible6 == "Vacio"){$med_sensible6 = "";}

if ($resistente1 == "Vacio"){$resistente1 = "";}
if ($resistente2 == "Vacio"){$resistente2 = "";}
if ($resistente3 == "Vacio"){$resistente3 = "";}
if ($resistente4 == "Vacio"){$resistente4 = "";}
if ($resistente5 == "Vacio"){$resistente5 = "";}
if ($resistente6 == "Vacio"){$resistente6 = "";}


 $sql11="select * from `detalle_antibiograma` where cod_grabacion = $cod_grabacion";
$result11 = $db->Execute($sql11);
 $codi=strtoupper($result11->fields["cod_grabacion"]);

if ($codi == ""){

  $sql1 = "INSERT INTO `detalle_antibiograma` (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `sensible1`, `sensible2`, `sensible3`, `sensible4`, `sensible5`, `sensible6`, `sensible7`, `med_sensible1`, `med_sensible2`, `med_sensible3`, `med_sensible4`, `med_sensible5`, `med_sensible6`, `med_sensible7`, `resistente1`, `resistente2`, `resistente3`, `resistente4`, `resistente5`, `resistente6`, `resistente7`, `observaciones` ) VALUES ('$cod_grabacion', '$nro_os', '$nro_paciente', '$nro_orden', '$nro_practica', '$sensible1', '$sensible2', '$sensible3', '$sensible4', '$sensible5', '$sensible6', '$sensible7', '$med_sensible1', '$med_sensible2', '$med_sensible3', '$med_sensible4', '$med_sensible5', '$med_sensible6', '$med_sensible7', '$resistente1', '$resistente2', '$resistente3', '$resistente4', '$resistente5', '$resistente6', '$resistente7', '$observaciones' )";
 $result11 = $db->Execute($sql1);
}else{
    $sql11 = "UPDATE `detalle_antibiograma` SET  `sensible1` = '$sensible1'  , `sensible2` = '$sensible2' , `sensible3` = '$sensible3' , `sensible4` = '$sensible4' , `sensible5` = '$sensible5' , `sensible6` = '$sensible6' , `med_sensible1` = '$med_sensible1'  , `med_sensible2` = '$med_sensible2' , `med_sensible3` = '$med_sensible3' , `med_sensible4` = '$med_sensible4' , `med_sensible5` = '$med_sensible5' , `med_sensible6` = '$med_sensible6' , `resistente1` = '$resistente1'  , `resistente2` = '$resistente2' , `resistente3` = '$resistente3' , `resistente4` = '$resistente4' , `resistente5` = '$resistente5' , `resistente6` = '$resistente6' , `observaciones` = '$observaciones'   WHERE `cod_grabacion` = $cod_grabacion LIMIT 1";
 $result11 = $db->Execute($sql11);
}




}elseif ($nro_practica == 408){
$aspecto=$_POST["aspecto"];
$enfresco=$_POST["enfresco"];
$enfresco1=$_POST["enfresco1"];

$giemsa=$_POST["giemsa"];
$giemsa1=$_POST["giemsa1"];
$pmn=$_POST["pmn"];




$sql11="select * from detalle_pmn where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
   $sql = "INSERT INTO detalle_pmn (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `aspecto`, `enfresco`, `enfresco1`, `giemsa`, `giemsa1`, `pmn`, `observaciones` ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$aspecto', '$enfresco', '$enfresco1' , '$giemsa', '$giemsa1', '$pmn' , '$observaciones' )";
$result = $db->Execute($sql);
}else{
    $sql = "UPDATE detalle_pmn SET `aspecto` = '$aspecto' , `enfresco` = '$enfresco' , `enfresco1` = '$enfresco1' , `pmn` = '$pmn' , `giemsa` = '$giemsa' , `giemsa1` = '$giemsa1'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

 



}elseif ($nro_practica == 903){
$muestra=$_POST["muestra"];
$coloracion=$_POST["coloracion"];
$cultivo=$_POST["cultivo"];
$nota=$_POST["nota"];



$sql11="select * from detalle_uretral where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
  $sql = "INSERT INTO detalle_uretral (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica` , `muestra`, `coloracion` , `cultivo` , `nota`  ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$muestra', '$coloracion' , '$cultivo' , '$nota' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_uretral SET `muestra` = '$muestra' , `coloracion` = '$coloracion'  ,`cultivo` = '$cultivo' ,`nota` = '$nota'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 931){
$muestra=$_POST["muestra"];
$celulas_epiteliales=$_POST["celulas_epiteliales"];
$leucocitos=$_POST["leucocitos"];
$piocitos=$_POST["piocitos"];
$elementos_hongos=$_POST["elementos_hongos"];
$trichomonas_vaginalis=$_POST["trichomonas_vaginalis"];
$test_aminas=$_POST["test_aminas"];
$coloracion=$_POST["coloracion"];
$cultivo=$_POST["cultivo"];
$cultivo1=$_POST["cultivo1"];
$cultivo2=$_POST["cultivo2"];


$sql11="select * from detalle_vaginal where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
  $sql = "INSERT INTO detalle_vaginal (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica` , `muestra`, `celulas_epiteliales`, `leucocitos`, `piocitos`, `elementos_hongos`, `trichomonas_vaginalis`, `test_aminas`, `coloracion` , `cultivo` , `cultivo1` , `cultivo2`  ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$muestra', '$celulas_epiteliales', '$leucocitos' , '$piocitos', '$elementos_hongos', '$trichomonas_vaginalis' , '$test_aminas' , '$coloracion' , '$cultivo' , '$cultivo1' , '$cultivo2' )";
$result = $db->Execute($sql);
}else{
  $sql = "UPDATE detalle_vaginal SET `muestra` = '$muestra' , `celulas_epiteliales` = '$celulas_epiteliales' , `leucocitos` = '$leucocitos' , `piocitos` = '$piocitos' , `elementos_hongos` = '$elementos_hongos' , `trichomonas_vaginalis` = '$trichomonas_vaginalis'  , `test_aminas` = '$test_aminas'  , `coloracion` = '$coloracion'  ,`cultivo` = '$cultivo'  ,`cultivo1` = '$cultivo1'  ,`cultivo2` = '$cultivo2'   WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 309){
$muestra=$_POST["muestra"];
$coloracion=$_POST["coloracion"];
$cultivo=$_POST["cultivo"];

$cultivo1=$_POST["cultivo1"];
$cultivo2=$_POST["cultivo2"];


$sql11="select * from detalle_exudado where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
  $sql = "INSERT INTO detalle_exudado (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica` , `muestra`, `coloracion` , `cultivo` , `cultivo1` , `cultivo2`  ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$muestra', '$coloracion' , '$cultivo' ,  '$cultivo1' ,  '$cultivo2' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_exudado SET `muestra` = '$muestra' , `coloracion` = '$coloracion'  ,`cultivo` = '$cultivo' ,`cultivo1` = '$cultivo1'  ,`cultivo2` = '$cultivo2' WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 931){
$muestra=$_POST["muestra"];
$celulas_epiteliales=$_POST["celulas_epiteliales"];
$leucocitos=$_POST["leucocitos"];
$piocitos=$_POST["piocitos"];
$elementos_hongos=$_POST["elementos_hongos"];
$trichomonas_vaginalis=$_POST["trichomonas_vaginalis"];
$test_aminas=$_POST["test_aminas"];
$coloracion=$_POST["coloracion"];
$cultivo=$_POST["cultivo"];

$cultivo1=$_POST["cultivo1"];
$cultivo2=$_POST["cultivo2"];


$sql11="select * from detalle_vaginal where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
  $sql = "INSERT INTO detalle_vaginal (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica` , `muestra`, `celulas_epiteliales`, `leucocitos`, `piocitos`, `elementos_hongos`, `trichomonas_vaginalis`, `test_aminas`, `coloracion` , `cultivo`  ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$muestra', '$celulas_epiteliales', '$leucocitos' , '$piocitos', '$elementos_hongos', '$trichomonas_vaginalis' , '$test_aminas' , '$coloracion' , '$cultivo' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_vaginal SET `muestra` = '$muestra' , `celulas_epiteliales` = '$celulas_epiteliales' , `leucocitos` = '$leucocitos' , `piocitos` = '$piocitos' , `elementos_hongos` = '$elementos_hongos' , `trichomonas_vaginalis` = '$trichomonas_vaginalis'  , `test_aminas` = '$test_aminas'  , `coloracion` = '$coloracion'  ,`cultivo` = '$cultivo'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 105){
$muestra=$_POST["muestra"];
$color=$_POST["color"];
$aspecto=$_POST["aspecto"];
$obs_micro=$_POST["obs_micro"];
$nicolle=$_POST["nicolle"];
$cultivo=$_POST["cultivo"];




$sql11="select * from detalle_bacteriologico where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_bacteriologico (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `muestra`, `color`, `aspecto`, `obs_micro`, `nicolle`, `cultivo`, `observaciones` ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$muestra', '$color', '$aspecto' , '$obs_micro', '$nicolle', '$cultivo' , '$observaciones' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_bacteriologico SET `muestra` = '$muestra' , `color` = '$color' , `aspecto` = '$aspecto' , `obs_micro` = '$obs_micro' , `nicolle` = '$nicolle' , `cultivo` = '$cultivo'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 547){


$resultado=$_POST["resultado"];
$sodio=$_POST["sodio"];
$potasio=$_POST["potasio"];
$cloro=$_POST["cloro"];




$sql11="select * from detalle_iono_urinario where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_iono_urinario (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `resultado` ,`sodio`, `potasio`, `cloro`, `observaciones`
 ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$resultado' ,  '$sodio', '$potasio', '$cloro' , '$observaciones' )";
 $result = $db->Execute($sql);
}else{

 $sql = "UPDATE detalle_iono_urinario SET `resultado` = '$resultado' , `sodio` = '$sodio' , `potasio` = '$potasio' , `cloro` = '$cloro'   WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}



}elseif ($nro_practica == 171){

$min=$_POST["min"];
$seg=$_POST["seg"];
$porcentaje=$_POST["porcentaje"];
$ttpk_seg=$_POST["ttpk_seg"];
$sangria=$_POST["sangria"];
$plaquetas=$_POST["plaquetas"];



$sql11="select * from detalle_coagulograma where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_coagulograma ( `cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `min`, `seg`, `porcentaje`, `ttpk_seg`, `observaciones`
 ) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$min', '$seg', '$porcentaje' , '$ttpk_seg', '$observaciones' )";
 $result = $db->Execute($sql);
}else{

 $sql = "UPDATE detalle_coagulograma SET `min` = '$min' , `seg` = '$seg' , `porcentaje` = '$porcentaje' , `ttpk_seg` = '$ttpk_seg' , `sangria` = '$sangria' , `plaquetas` = '$plaquetas'   WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}



}elseif ($nro_practica == 615){

$suero=$_POST["suero"];
$quilomicrones=$_POST["quilomicrones"];
$beta=$_POST["beta"];
$prebeta=$_POST["prebeta"];
$alfa=$_POST["alfa"];
$observaciones=$_POST["observaciones"];




$sql11="select * from detalle_lipidograma where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
 $sql = "INSERT INTO detalle_lipidograma ( `cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `suero`, `quilomicrones`, `beta`, `prebeta`, `alfa`, `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$suero', '$quilomicrones', '$beta' , '$prebeta', '$alfa', '$observaciones' )";
 $result = $db->Execute($sql);
}else{

 $sql = "UPDATE detalle_lipidograma SET `suero` = '$suero' , `quilomicrones` = '$quilomicrones' , `beta` = '$beta' , `prebeta` = '$prebeta'  , `alfa` = '$alfa' , `observaciones` = '$observaciones'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}elseif ($nro_practica == 905){

$diuresis=$_POST["diuresis"];
$valor_hallado=$_POST["valor_hallado"];

$sql11="select * from detalle_uricosuria where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];

if ($cod == ""){
  $sql = "INSERT INTO detalle_uricosuria (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `diuresis`, `valor_hallado`,  `observaciones`) VALUES  ('$cod_grabacion' , '$nro_os' , '$nro_laboratorio' , '$nro_orden' , '$nro_practica' , '$diuresis', '$valor_hallado', '$observaciones' )";
$result = $db->Execute($sql);
}else{
 $sql = "UPDATE detalle_uricosuria SET `diuresis` = '$diuresis', `valor_hallado` = '$valor_hallado'  WHERE cod_grabacion = $cod_grabacion LIMIT 1";
 $result = $db->Execute($sql);
}

}else{

$valor=$_POST["valor"];
$referencia=$_POST["referencia"];
$referencia1=$_POST["referencia1"];
$referencia2=$_POST["referencia2"];
$referencia3=$_POST["referencia3"];
$observaciones3=$_POST["observaciones3"];


$sql11="select * from `detalle_referencia` where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);

$cod=$result11->fields["cod_grabacion"];



$nro_refe=$_POST["nro_ref"];
for ($i=0;$i<count($nro_refe);$i++)    
	{     
	$nro_ref = $nro_refe[$i];    
	}


$sql = "UPDATE `detalle` SET `nro_ref` = '$nro_ref'  WHERE `cod_grabacion` = '$cod_grabacion' AND `nro_practica` = '$nro_practica'  LIMIT 1";
$result = $db->Execute($sql);


if ($cod == ""){
 $sql = "INSERT INTO detalle_referencia (`cod_grabacion`, `nro_os`, `nro_paciente`, `nro_orden`, `nro_practica`, `valor`, `referencia`, `observaciones`, `referencia1`, `referencia2`, `referencia3`, `cod_operacion`) VALUES ('$cod_grabacion', '$nro_os', '$nro_paciente', '$nro_orden', '$nro_practica', '$valor', '$referencia', '$observaciones3', '$referencia1', '$referencia2', '$referencia3', '');";
 $result = $db->Execute($sql);
}else{
 $sql = "UPDATE `detalle_referencia` SET `valor` = '$valor', `referencia` = '$referencia', `observaciones` = '$observaciones3' , `referencia1` = '$referencia1' , `referencia2` = '$referencia2' , `referencia3` = '$referencia3' WHERE `cod_grabacion` = '$cod_grabacion' AND `nro_practica` = '$nro_practica'  LIMIT 1";
$result = $db->Execute($sql);
}




}



$banderin = 1;
include ("emision_mod.php");


?>

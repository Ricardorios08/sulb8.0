<?php 

include("../../conexiones/config.inc.php");

$nro_practica = "663978";
$metodo = "Método: RT-PCR en tiempo real";

echo $sql="select * from `convenio_practica_complejo`  where `cod_practica` = $nro_practica";
$result = $db->Execute($sql);
$cod=strtoupper($result->fields["cod_practica"]);

if ($cod == ""){
echo $a = "INSERT INTO `convenio_practica_complejo` (`cod_practica`, `renglon1`, `renglon1_2`, `renglon1_3`, `renglon1_4`, `renglon2`, `renglon2_2`, `renglon2_3`, `renglon2_4`, `renglon3`, `renglon3_2`, `renglon3_3`, `renglon3_4`, `renglon4`, `renglon4_2`, `renglon4_3`, `renglon4_4`, `renglon5`, `renglon5_2`, `renglon5_3`, `renglon5_4`, `renglon6`, `renglon6_2`, `renglon6_3`, `renglon6_4`, `renglon7`, `renglon7_2`, `renglon7_3`, `renglon7_4`, `renglon8`, `renglon8_2`, `renglon8_3`, `renglon8_4`, `renglon9`, `renglon9_2`, `renglon9_3`, `renglon9_4`, `renglon10`, `renglon10_2`, `renglon10_3`, `renglon10_4`, `renglon11`, `renglon11_2`, `renglon11_3`, `renglon11_4`, `renglon12`, `renglon12_2`, `renglon12_3`, `renglon12_4`, `renglon13`, `renglon13_2`, `renglon13_3`, `renglon13_4`, `renglon14`, `renglon14_2`, `renglon14_3`, `renglon14_4`, `renglon15`, `renglon15_2`, `renglon15_3`, `renglon15_4`, `renglon16`, `renglon16_2`, `renglon16_3`, `renglon16_4`) VALUES
($nro_practica, '$metodo', '', '', '4', '', '', '', '4', 'FECHA DE EXTRACCION MUESTRA:', '', '', '1', ' ', '', '', '4', 'HORA DE EXTRACCION:', 'hs', '', '1', '', '', '', '4', 'HORA DE PROCESAMIENTO:', 'hs', '', '1', '', '', '', '4', 'RESULTADO:', '', '', '1', '', '', '', '4', 'TIPO DE MUESTRA', '', '', '1', '', '', '', '4', 'CT', '', '', '1', '', '', '', '4', '', '', '', '4', '', '', '', '4')";
$result = $db->Execute($a);
} 

echo "<br>";
echo "<br>";

$nro_practica = "663976";
$metodo = "Método: PANBIO";

echo $sql="select * from `convenio_practica_complejo`  where `cod_practica` = $nro_practica";
$result = $db->Execute($sql);
$cod=strtoupper($result->fields["cod_practica"]);

if ($cod == ""){
echo $a = "INSERT INTO `convenio_practica_complejo` (`cod_practica`, `renglon1`, `renglon1_2`, `renglon1_3`, `renglon1_4`, `renglon2`, `renglon2_2`, `renglon2_3`, `renglon2_4`, `renglon3`, `renglon3_2`, `renglon3_3`, `renglon3_4`, `renglon4`, `renglon4_2`, `renglon4_3`, `renglon4_4`, `renglon5`, `renglon5_2`, `renglon5_3`, `renglon5_4`, `renglon6`, `renglon6_2`, `renglon6_3`, `renglon6_4`, `renglon7`, `renglon7_2`, `renglon7_3`, `renglon7_4`, `renglon8`, `renglon8_2`, `renglon8_3`, `renglon8_4`, `renglon9`, `renglon9_2`, `renglon9_3`, `renglon9_4`, `renglon10`, `renglon10_2`, `renglon10_3`, `renglon10_4`, `renglon11`, `renglon11_2`, `renglon11_3`, `renglon11_4`, `renglon12`, `renglon12_2`, `renglon12_3`, `renglon12_4`, `renglon13`, `renglon13_2`, `renglon13_3`, `renglon13_4`, `renglon14`, `renglon14_2`, `renglon14_3`, `renglon14_4`, `renglon15`, `renglon15_2`, `renglon15_3`, `renglon15_4`, `renglon16`, `renglon16_2`, `renglon16_3`, `renglon16_4`) VALUES
($nro_practica, '$metodo', '', '', '4', '', '', '', '4', 'FECHA DE EXTRACCION MUESTRA:', '', '', '1', ' ', '', '', '4', 'HORA DE EXTRACCION:', 'hs', '', '1', '', '', '', '4', 'HORA DE PROCESAMIENTO:', 'hs', '', '1', '', '', '', '4', 'RESULTADO:', '', '', '1', '', '', '', '4', 'TIPO DE MUESTRA', '', '', '1', '', '', '', '4', 'CT', '', '', '1', '', '', '', '4', '', '', '', '4', '', '', '', '4')";
$result = $db->Execute($a);
} 

echo $a = "ALTER TABLE `ordenes` ADD `id_sisa` INT(15) NOT NULL AFTER `validada_por`, ADD `id_sisa_codigo_barra` VARCHAR(100) NOT NULL AFTER `id_sisa`"; 
$result = $db->Execute($a);


 /*
CREATE TABLE `validadores` (
  `cod_validador` int(2) NOT NULL,
  `nombre_validador` varchar(40) COLLATE latin1_spanish_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;
COMMIT;

*/
<?php $PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'temp/';
  

    if (!file_exists($PNG_TEMP_DIR))
        mkdir($PNG_TEMP_DIR);
    
    
 
echo "***".$cod_grabacion;
 echo "****". $filename = $PNG_TEMP_DIR.$cod_grabacion.'.png';
  
 $url = "www.labfast.com.ar";
$leer="http://".$url."/laboratorio.6.0/a_sectores/qr/modelos/a5/w_labfast_a4?sfdds_eredfgrtyddsd3ffs_ered34ffs_eredf=466787&&nro_paciente=<?php print("$nro_paciente");?>&&cod_grabacion=<?php print("$cod_grabacion");?>&&fecha_grabacion=<?php print("$fecha_grabacion");?>&&modulo=<?php print("$modulo");?>&&usuario=<?php print("$usuario");?>";
    $errorCorrectionLevel = 'L';
       $matrixPointSize = 4;
 
     // $filename = $PNG_TEMP_DIR.'test'.md5($_REQUEST['data'].'|'.$errorCorrectionLevel.'|'.$matrixPointSize).'.png';
      
		QRcode::png($leer, $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
      


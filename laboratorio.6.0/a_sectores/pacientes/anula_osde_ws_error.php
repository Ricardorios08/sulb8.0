<?PHP 


$tipo_transaccion = "04A";



$cuit_financiador = "30546741253";
//$cuit_prestador = "30708402911"; // anular cuando empiece a funcionar...

$afil = "62090275102";
$id = rand();

$ws = "ws.itcsoluciones.com:48080/jSitelServlet/Do?";
$pas = "pas=32dbf220f1ab2303592b4a076162c221600ef704";
$pas_abm = "a81757c8-0dc4-1030-9364-001a6464572c";

//$numero_credencial = "61667853201";
$tipo_transaccion = "04A";
$codigo_financiador = "11";
//$cuit_prestador = "30689310547"; // SV LABORATORIO

$codigo_financiador = "26"; // SWISS
$cuit_financiador = "30654855168";



 // $mensaje = "ws.itcsoluciones.com:48080/jSitelServlet/Do?pas=e1e702ba-65a3-102f-9fa6-001a6464572c&msj=<Mensaje><EncabezadoMensaje><VersionMsj>1.0</VersionMsj>  <NroReferenciaCancel>".$autorizacion_ws."</NroReferenciaCancel><TipoTransaccion>".$tipo_transaccion."</TipoTransaccion><IdMsj>".$id."</IdMsj><InicioTrx><FechaTrx>".$fechaTrx."</FechaTrx><HoraTrx>".$HoraTrx."</HoraTrx></InicioTrx><Financiador><CuitFinanciador>".$cuit_financiador."</CuitFinanciador></Financiador><Prestador><CuitPrestador>".$cuit_prestador."</CuitPrestador></Prestador></EncabezadoMensaje><EncabezadoAtencion><Efector/><Prescriptor/><Credencial><NumeroCredencial>".$numero_credencial."</NumeroCredencial><Track>".$numero_credencial."</Track></Credencial><Atencion><FechaAtencion>".$fechfecha."</FechaAtencion></Atencion></EncabezadoAtencion></Mensaje>";

echo "--".$autorizacion_ws = $_REQUEST['autorizacion_ws'];
echo $numero_credencial = $_REQUEST['numero_credencial'];// 1020999020049;
echo $cuit_swiss = $_REQUEST['numero_credencial']; //27141492344;

 
  $mensaje = "ws.itcsoluciones.com:48080/jSitelServlet/Do?pas=".$pas_abm."&msj=<Mensaje><EncabezadoMensaje><VersionMsj>1.0</VersionMsj><NroReferenciaCancel>".$autorizacion_ws."</NroReferenciaCancel><TipoTransaccion>04A</TipoTransaccion><IdMsj>".$id."</IdMsj><InicioTrx><FechaTrx>".$fechaTrx."</FechaTrx><HoraTrx>".$HoraTrx."</HoraTrx></InicioTrx><Financiador><CodigoFinanciador>".$codigo_financiador."</CodigoFinanciador><CuitFinanciador>".$cuit_financiador."</CuitFinanciador></Financiador><Prestador><CuitPrestador>".$cuit_swiss."</CuitPrestador><SucursalPrestador>".$sucursal_swiss."</SucursalPrestador></Prestador></EncabezadoMensaje><EncabezadoAtencion><Efector/><Prescriptor/><Credencial><NumeroCredencial>".$numero_credencial."</NumeroCredencial></Credencial><Atencion><FechaAtencion></FechaAtencion></Atencion></EncabezadoAtencion></Mensaje>";


file_put_contents("anula_swiss_error.xml", $mensaje);
 

/*
178847292
178847293
178847295
178847296
178847297
178847299
178847201
178847202
178847204
178847206
178847208
178847209
178847311
178847314

*/

 $myText = (string)$mensaje;


require_once("../../nusoap/lib/nusoap.php");
$wsdl='http://fa000651.ferozo.com/nusoap/lib/web_service.php?wsdl';

//$wsdl='http://sistemadeordenes.com.ar/sulb/nusoap/lib/web_service.php?wsdl';

$client=new nusoap_client($wsdl, 'wsdl');  
$param1=array('xml'=>$mensaje , 'variable2'=>$nro_afiliado444);
     $response= $client->call('itc', $param1);

    file_put_contents("respuesta_swiss_anula_error.xml", $response);


var_dump($response);


unlink('respuesta_swiss_anula_error.xml');
unlink('anula_swiss_error.xml');
file_put_contents("respuesta_swiss_anula_error.xml", $mensaje);
file_put_contents("anula_swiss_error.xml", $response);








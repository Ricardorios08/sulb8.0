<?php
//Alta de encabezado sisa
include("../../conexiones/config.inc.php");


 $nro_paciente=$_POST["nro_paciente"];
$usuario=$_POST["usuario"];

$cod_grabacion=$_REQUEST["cod_grabacion"];


$tipo_docs=$_POST["tipo_doc"];
for ($i=0;$i<count($tipo_docs);$i++)    
{     
$tipo_doc = $tipo_docs[$i];    
}

if ($tipo_doc == ""){
echo "<h4> NO PUEDE QUEDAR VACIO TIPO DOC</H5>";
exit;
}

$dni=$_POST["dni"];
$nombre=$_POST["nombre"];
$apellido=$_POST["apellido"];



$sex=$_POST["sexo"];
	for ($i=0;$i<count($sex);$i++)    
	{     
	$sexo = $sex[$i];    
	}

if ($sexo == ""){
echo "<h4> NO PUEDE QUEDAR VACIO</H5>";
exit;
}

$dia=$_POST["dia"];
$mes=$_POST["mes"];
$anio=$_POST["anio"];
$fecha_nacimiento=$dia."-".$mes."-".$anio;

if ($nro_paciente == ""){
	$leyenda = "NO INGRESO Nº PACIENTE";
	include ("../../alertas/campo_informacion2.php");
	exit;}






////////////////





$id_localida=$_POST["id_localidad"];
	for ($i=0;$i<count($id_localida);$i++)    
	{     
	$id_localidad = $id_localida[$i];    
	}

if ($id_localidad == ""){
echo "<h4> NO PUEDE QUEDAR VACIO LOCALIDAD</H5>";
exit;
}



$idEstablecimientoCarg=$_POST["idEstablecimientoCarga"];
	for ($i=0;$i<count($idEstablecimientoCarg);$i++)    
	{     
	$idEstablecimientoCarga = $idEstablecimientoCarg[$i];    
	}

if ($idEstablecimientoCarga == ""){
echo "<h4> NO PUEDE QUEDAR VACIO ESTABLECIMIENTO</H5>";
exit;
}



$id_departament=$_POST["id_departamento"];
	for ($i=0;$i<count($id_departament);$i++)    
	{     
	$id_departamento = $id_departament[$i];    
	}

if ($id_departamento == ""){
echo "<h4> NO PUEDE QUEDAR VACIO PROVINCIA</H5>";
exit;
}



$idProvinci=$_POST["idProvincia"];
	for ($i=0;$i<count($idProvinci);$i++)    
	{     
	$idProvincia = $idProvinci[$i];    
	}

if ($idProvincia == ""){
echo "<h4> NO PUEDE QUEDAR VACIO PROVINCIA</H5>";
exit;
}


 $sql = "SELECT * FROM z_sisa_provincias where nombre_provincia like '$idProvincia'";
$result = $db->Execute($sql);
$idProvincia=$result->fields["idProvincia"];

$idPai=$_POST["idPais"];
	for ($i=0;$i<count($idPai);$i++)    
	{     
	$idPais = $idPai[$i];    
	}

if ($idPais == ""){
echo "<h4> NO PUEDE QUEDAR VACIO PAIS</H5>";
exit;
}


$grup=$_POST["grupo"];
	for ($i=0;$i<count($grup);$i++)    
	{     
	$idGrupoEvento = $grup[$i];    
	}

if ($idGrupoEvento == ""){
echo "<h4> NO PUEDE QUEDAR VACIO GRUPO</H5>";
exit;
}


$event=$_POST["evento"];
	for ($i=0;$i<count($event);$i++)    
	{     
	$idEvento = $event[$i];    
	}

if ($idEvento == ""){
echo "<h4> NO PUEDE QUEDAR VACIO EVENTO</H5>";
exit;
}


$manua=$_POST["manual"];
	for ($i=0;$i<count($manua);$i++)    
	{     
	$idClasificacionManualCaso = $manua[$i];    
	}

if ($idClasificacionManualCaso == ""){
echo "<h4> NO PUEDE QUEDAR VACIO MANUAL</H5>";
exit;
}


 $idPais;echo "<br>";
 $idProvincia;echo "<br>";
 $id_departamento;echo "<br>";




$url = "https://ws400-qa.sisa.msal.gov.ar/snvsCasoNominal/v2/snvsCasoNominal"; // produccion
$url = "https://ws400-qa.sisa.msal.gov.ar/snvsCasoNominal/v2/snvsCasoNominal";

$ch = curl_init($url);

//$apellido = "RR";
//$nombre= "RR";
//$dni= 28172981;
//$tipo_doc = '1';
//$sexo = "M";
//$fecha_nacimiento = "1980-08-23";
//$fecha_nacimiento = "23-08-1980";
$calle = "xxaaa";
//$idDepartamento = 328;
//$idLocalidad = 50028020;
//$idProvincia = 13;
//$idPais =200;
$telefono = "0000000";
$mail = "xxxxx@xxxx.com";

//$idGrupoEvento =189;
//$idEvento = 310;
//$idClasificacionManualCaso = 260;
//$fechaPapel = "07-02-2022";
$fechaPapel = date("d-m-Y");



//$idEstablecimientoCarga =50500072859899;


$headers[] = 'Accept: application/json';
$headers[] = 'Content-Type: application/json;charset=UTF-8';

/*$headers[] = 'app_id: matorres2';
$headers[] = 'app_key: 12345';*/
 
$headers[] = 'app_id: PruebasWSQA_SNVS_ID';
$headers[] = 'app_key: PruebasWSQA_SNVS_KEY';
 



$json = '{"ciudadano": {
        "apellido": "'.$apellido.'",
        "nombre": "'.$nombre.'",
        "tipoDocumento": "'.$tipo_doc.'",
        "numeroDocumento": "'.$dni.'",
        "sexo": "'.$sexo.'",
        "fechaNacimiento": "'.$fecha_nacimiento.'",
        "paisEmisionTipoDocumento": null,
        "seDeclaraPuebloIndigena": "No",
        "domicilio": {
            "calle": "'.$calle.'",
            "idDepartamento": "'.$id_departamento.'",
            "idLocalidad": "'.$id_localidad.'",
            "idProvincia": "'.$idProvincia.'",
            "idPais": "'.$idPais.'"
        },
        "telefono": "'.$telefono.'",
        "mail": "'.$mail.'",
        "personaACargo": {
            "tipoDocumento": null,
            "numeroDocumento": null,
            "vinculo": null
        }
    },
    "eventoCasoNominal": {
        "idGrupoEvento": "'.$idGrupoEvento.'",
        "idEvento": "'.$idEvento.'",
        "idClasificacionManualCaso": "'.$idClasificacionManualCaso.'",
        "fechaPapel": "'.$fechaPapel.'",
        "idEstablecimientoCarga": "'.$idEstablecimientoCarga.'"
    }
}'
;


 






curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result1 = curl_exec($ch);
curl_close($ch);

//var_dump ($result1);






$obj = json_decode($result1);
$status = $obj->{'status'}; echo "<br>";
$timestamp = $obj->{'timestamp'}; echo "<br>";
echo "RESULTADO: ".$resultado= $obj->{'resultado'}; echo "<br>";
echo "NRO DE EVENTO SISA: ".$id_caso= $obj->{'id_caso'}; echo "<br>";
echo "DESCRIPCION: ".$description = $obj->{'description'}; echo "<br>";
 
echo $sql = "UPDATE ordenes SET `id_sisa` = '$id_caso' WHERE `cod_grabacion` = $cod_grabacion";
mysql_query($sql);

$fecha_toma = date("d-m-Y");
$idEstablecimientoCarga =125152;

$url1 = "http://laboratoriomuestrasqa.sisa.msal.gov.ar/snvsLaboratoriosMuestra/v1/eventoMuestras";
$ch1 = curl_init($url1);

$headers1[] = 'Accept: application/json';
$headers1[] = 'Content-Type: application/json;charset=UTF-8';

/*$headers[] = 'app_id: matorres2';
$headers1[] = 'app_key: 12345';*/
 
$headers1[] = 'app_id: PruebasWSQA_API75_ID';
$headers1[] = 'app_key: PruebasWSQA_API75_KEY';


$json1 = '{
    "adecuada": true,
    "aislamiento": false,
    "fechaToma": "'.$fecha_toma.'",
    "idEstablecimientoToma": "'.$idEstablecimientoCarga.'",
    "idEventoCaso": "'.$id_caso.'",
    "idMuestra": 105,
    "idtipoMuestra": 4,
    "muestra": true
}';

var_dump($json1);
echo "<br>";


curl_setopt($ch1, CURLOPT_POSTFIELDS, $json1);
curl_setopt($ch1, CURLOPT_HTTPHEADER, $headers1); 
curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);

$result11 = curl_exec($ch1);
curl_close($ch1);


var_Dump($result11);

echo "<br>";

$obj = json_decode($result11);
echo $status = $obj->{'status'}; echo "<br>";
echo $timestamp = $obj->{'timestamp'}; echo "<br>";
echo $resultado= $obj->{'resultado'}; echo "<br>";
echo $id_muestra= $obj->{'id_caso'}; echo "<br>";
echo $description = $obj->{'description'}; echo "<br>";


//////////////

  
$idEstablecimientoUsado =125152; //amugenal

//estudios para diagnostico etiologicas
$url2 = "http://snvslaboratoriosapiqa.sisa.msal.gov.ar/snvsLaboratorios/v1/pruebaMuestras";
$ch2 = curl_init($url2);

$headers2[] = 'Accept: application/json';
$headers2[] = 'Content-Type: application/json;charset=UTF-8';

/*$headers[] = 'app_id: matorres2';
$headers[] = 'app_key: 12345';*/
 
$headers2[] = 'app_id: PruebasWSQA_API76_ID';
$headers2[] = 'app_key: PruebasWSQA_API76_KEY';

 
 
$fecha_recepcion = date("d-m-Y");
$json2 = '{
	"derivada": false,
	"fechaEmisionResultado": '.$fecha_recepcion.',
	"fechaRecepcion": '.$fecha_recepcion.',
	"idDerivacion": null,
	"idEstablecimiento":'.$idEstablecimientoUsado.',
	"idEvento": '.$idEvento.',
	"idEventoMuestra": '.$id_muestra.',
	"idPrueba": 1082,
	"idResultado": 509,
	"idTipoPrueba": 727,
	"noApta": true,
	"valor": ""
}';


var_dump($json2);
echo "<br>";

 //1076 pcr
curl_setopt($ch, CURLOPT_POSTFIELDS, $json2);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers2); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result12 = curl_exec($ch2);
curl_close($ch2);


var_Dump($result12);

echo "<br>";

$obj = json_decode($result12);
echo $status = $obj->{'status'}; echo "<br>";
echo $timestamp = $obj->{'timestamp'}; echo "<br>";
echo $resultado= $obj->{'resultado'}; echo "<br>";
echo $id_caso= $obj->{'id_caso'}; echo "<br>";

echo $description = $obj->{'description'}; echo "<br>";
 
exit;



 



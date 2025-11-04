 <!DOCTYPE html>
<html>
<head>

 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

<link href="../../menus.css" rel="stylesheet" type="text/css" />
<link href="../../css/botonera.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="../../drivers/assets/css/Select-Search.css">
 <link rel="stylesheet" href="../../drivers/assets/css/styles.css">
<script>


function showUser(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (xmlhttp.readyState==4 && xmlhttp.status==200) {
      document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","getuser.php?q="+str,true);
  xmlhttp.send();
}
</script>

<script language="javascript">
function on_load()
{
document.getElementById("apellido").focus();
}


function verif_caracter(obj,evt)
{

	evt = (evt) ? evt : event;
	var charCode = (evt.charCode) ? evt.charCode : ((evt.which) ? evt.which : evt.keyCode);
	if (charCode == 13) 

	{
		switch(obj.id)
		{
				case "nro_paciente":
				document.getElementById("nro_afiliado").focus();
				break;
				case "nro_afiliado":
				document.getElementById("apellido").focus();
				break;
					case "apellido":
				document.getElementById("nombre").focus();
				break;

				case "nombre":
				document.getElementById("nro_documento").focus();
				break;
				case "nro_documento":
				document.getElementById("domicilio").focus();
				break;
			

				case "domicilio":
				document.getElementById("telefono").focus();
				break;
				case "telefono":
				document.getElementById("celular").focus();
				break;
				case "celular":
				document.getElementById("dia").focus();
				break;
				case "dia":
				document.getElementById("mes").focus();
				break;
				case "mes":
				document.getElementById("anio").focus();
				break;
				case "anio":
				document.getElementById("GUARDAR").focus();
				break;

				


				
		}
		return false;
	}
	return true;
}


</script>

<style type="text/css">
<!--
.Estilo25 {font-family: "Trebuchet MS"}
.Estilo44 {	color: #FF0000;
	font-family: "Trebuchet MS";
}
.Estilo41 {font-size: 12px}
.Estilo45 {font-family: "Trebuchet MS"; font-size: 12px; }
.Estilo46 {font-family: "Trebuchet MS"; font-size: 24px; }

</style> 
<BODY onload = "on_load()">

<?php 
include ("../../conexiones/config.inc.php");

$nro_paciente = $_REQUEST['nro_paciente'];
$usuario = $_REQUEST['usuario'];
ECHO "*******".$cod_grabacion = $_REQUEST['cod_grabacion'];

$tipo_operador = $_REQUEST['tipo_operador'];
 $sql="select * from pacientes where nro_paciente = $nro_paciente";
$result = $db->Execute($sql);

$nro_paciente=$result->fields["nro_paciente"];
$nro_afiliado=$result->fields["nro_afiliado"];
$nombre=$result->fields["nombre"];
$apellido=$result->fields["apellido"];
$tipo_doc=$result->fields["tipo_doc"];
$nro_documento=$result->fields["nro_documento"];
$nro_os=$result->fields["nro_os"];

$plan=$result->fields["plan"];

 $sql2="select * from planes_os where nro_os like '$nro_os' and nro_plan = '$plan' OR nombre_plan = '$plan'";
$result2 = $db->Execute($sql2);


 $nombre_plan=$result2->fields["nombre_plan"];




 $sql1="SELECT * FROM datos_os where nro_os = $nro_os";
$result1 = $db->Execute($sql1);

$sigla=$result1->fields["sigla"];

$domicilio=$result->fields["domicilio"];
$localidad=$result->fields["localidad"];
$telefono=$result->fields["telefono"];
$celular=$result->fields["celular"];
$sexo=$result->fields["sexo"];
 $fecha_nacimiento=$result->fields["fecha_nacimiento"];
$tipo_afiliado=$result->fields["tipo_afiliado"];

 
switch ($tipo_afiliado){
	case "0":{
		
$tp_afiliado = "NO GRAVADO (OBLIGATORIO) EXENTO";

		BREAK;
	}

		case "1":{
		
$tp_afiliado = "GRAVADO (VOLUNTARIO) CON IVA";

		BREAK;
	}



}




if ($fecha_nacimiento == "0000-00-00"){
$dia = "";
$mes = "";
$anio = "";

}else{
$dia = substr($fecha_nacimiento,8,2);
$mes= substr($fecha_nacimiento,5,2);
$anio = substr($fecha_nacimiento,0,4);
}
	
		IF ($sexo == "Masculino"){
			$sexo = "M";
			}else{
			$sexo = "F";
		}




?>

<form action="registrar_evento.php" method="post">
<table  width="800" border="0" cellspacing="0">
    <!--DWLayoutTable-->
    <tr bordercolor="#FFFFFF" bgcolor="#E6E6E6">
      <td height="37" colspan="3"><div align="center" class="Estilo46">DATOS PARA ENVIAR A SISA </div></td>
    </tr>
    <tr align="center" bordercolor="#FFFFFF">
      <td width="146" height="24" bgcolor="#F0F0F0">
      <div align="right" class="Estilo25">
        <div align="left"><font color="#000000" size="2"> N&ordm; PACIENTE </font></div>
      </div></td>
      <td bgcolor="#F0F0F0"><div align="left">
          <font color="#000000" size="2">
          <input name="nro_paciente" type="text" id="nro_paciente" onKeyPress="return verif_caracter(this,event)" size="8" maxlength="8" value = "<?php echo $nro_paciente;?>">
      </font></div></td>
      <td bgcolor="#F0F0F0"><a href="https://sisaqa.msal.gov.ar/sisaqa/#sisa" title="SISA" accesskey="T" target="_blank">IR A SISA</a></td>
  </tr>
    
    
    <tr bordercolor="#FFFFFF">
      <td height="24" bgcolor="#F0F0F0"><div align="right" class="Estilo25">
        <div align="left"><font color="#000000" size="2">APELLIDO</font></div>
      </div></td>
      <td colspan="2" bgcolor="#F0F0F0">        <font color="#000000" size="2">
      <input name="apellido" type="text" id="apellido"onKeyPress="return verif_caracter(this,event)" size="30" maxlength="30" value = "<?php echo $apellido;?>">
      </font></td>
  </tr>

      <tr bordercolor="#FFFFFF">
      <td height="24" bgcolor="#F0F0F0"><div align="right" class="Estilo25">
        <div align="left"><font color="#000000" size="2">NOMBRE </font></div>
      </div></td>
      <td colspan="2" bgcolor="#F0F0F0">        <font color="#000000" size="2">
      <input name="nombre" type="text" id="nombre"onKeyPress="return verif_caracter(this,event)" size="30" maxlength="30" value = "<?php echo $nombre;?>">
      </font></td>
  </tr>


    <tr bordercolor="#FFFFFF">
      <td height="24" bgcolor="#F0F0F0"><div align="right" class="Estilo25">
        <div align="left"><font color="#000000" size="2">DOCUMENTO</font></div>
      </div></td>
      <td colspan="2" bgcolor="#F0F0F0">        <font color="#000000" size="2"><strong><font color="#000000" size="2">
        <select name="tipo_doc[]" id="tipo_doc"onkeypress="return verif_caracter(this,event)">
          <option value="1">D.N.I </option>
        </select>
      </font></strong>
          <strong><font color="#000000" size="2">
          <input name="dni" type="text" id="dni"  value = "<?php echo $nro_documento;?>" size="8" maxlength="8">
      </font><font size="2"><span class="Estilo44">* obligatorio</span></font></strong></font></td>
  <tr bordercolor="#FFFFFF">
      <td height="26" bgcolor="#F0F0F0"><div align="right" class="Estilo25">
        <div align="left"><font size="2">SEXO</font></div>
    </div></td>
      <td colspan="2" bgcolor="#F0F0F0"><font color="#000000" size="2">
       <select name="sexo[]" id="select6" onkeypress="return verif_caracter(this,event)"><optgroup label="SELECCIONADA"> </optgroup>
        <option value="<?php echo $sexo;?>"><span class="Estilo41"><font color="#000000"><?php echo $sexo;?></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000" size="2"></font><font color="#000000" size="2"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000" size="2"></font><font color="#000000" size="2"></font></span></option>
        </optgroup>
                
        <option value="M"><span class="Estilo41"><font color="#000000">M</font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000" size="2"></font><font color="#000000" size="2"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000" size="2"></font><font color="#000000" size="2"></font></span></option>
        <option value ="F"><span class="Estilo41"><font color="#000000">F</font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000" size="2"></font><font color="#000000" size="2"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000"></font><font color="#000000" size="2"></font><font color="#000000" size="2"></font></span></option>
      </select> 
    </font><font size="2"><span class="Estilo44">* obligatorio </span></font></td>
  <tr bordercolor="#FFFFFF">
      <td height="24" bgcolor="#F0F0F0"><div align="right" class="Estilo25">
        <div align="left"><font size="2">FECHA NACIMIENTO </font></div>
    </div></td>
      <td colspan="2" bgcolor="#F0F0F0"><font color="#000000" size="2">
        <input name="dia" type="text" id="dia"onKeyPress="return verif_caracter(this,event)" value="<?php echo $dia;?>" size="2" maxlength="2">
/
<input name="mes" type="text" id="mes"onKeyPress="return verif_caracter(this,event)" value="<?php echo $mes;?>" size="2" maxlength="2">
/
<input name="anio" type="text" id="anio"onKeyPress="return verif_caracter(this,event)" value="<?php echo $anio;?>" size="3" maxlength="4">
      </font><font size="2"><span class="Estilo44">* obligatorio</span></font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">ESTABLECIMIENTO</font></td>
    <td colspan="2" bgcolor="#F0F0F0"><font color="#000000" size="2">
      <select name="idEstablecimientoCarga[]" id="idEstablecimientoCarga[]" onkeypress="return verif_caracter(this,event)">
        <option value="50500072859899">TORRES MARTIN</option>
            </select>
    </font><font size="2"><span class="Estilo44">* obligatorio</span></font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">PAIS</font></td>
    <td colspan="2" bgcolor="#F0F0F0"><font color="#000000" size="2">
     <?php 
$sql = "SELECT * FROM z_sisa_pais order by nombre_pais";
$result = $db->Execute($sql);
echo "<select name=idPais[] size=1 id =idPais class='custom-select chosen' style='color: #B9CAF0' onKeyPress='return verif_caracter(this,event)'>";
echo "<option value='200'>ARGENTINA</option>";
if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$idpais=$result->fields["idpais"];
$nombre_pais=strtoupper($result->fields["nombre_pais"]);
$nacionalidad=strtoupper($result->fields["nacionalidad"]);
echo"<option value='$idpais'>$nombre_pais ($nacionalidad)</option>";
$result->MoveNext();}
echo"</select>";
?>

    </font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">PROVINCIA</font></td>
    <td colspan="2" bgcolor="#F0F0F0"><font color="#000000" size="2">
<?php 
$sql = "SELECT * FROM z_sisa_provincias order by nombre_provincia";
$result = $db->Execute($sql);
echo "<select name=idProvincia[] class='custom-select chosen' style='color: #B9CAF0' size=1 id =idProvincia onKeyPress='return verif_caracter(this,event)' onchange='showUser(this.value)'>";
//echo "<option value='13'>MENDOZA</option>";
if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$idProvincia=$result->fields["idProvincia"];
$nombre_provincia=strtoupper($result->fields["nombre_provincia"]);
echo"<option value='$nombre_provincia'>$nombre_provincia</option>";
$result->MoveNext();}
echo"</select>";
?>

    </font></td>
 </tr>
</table>
 <input type="hidden" name="cod_grabacion"  value="<?php echo $cod_grabacion;?>">


<div id="txtHint"><b></b></div>

</body>

 <script src="../../drivers/assets/js/jquery.min.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
        <script src="../../drivers/assets/js/Select-Search.js"></script>


 

</html>
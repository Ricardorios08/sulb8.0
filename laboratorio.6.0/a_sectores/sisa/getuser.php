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
  xmlhttp.open("GET","getuser1.php?q="+str,true);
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

//echo "aa".$q = intval($_GET['q']);
$q = $_GET['q'];


?>

<table  width="800" border="0" cellspacing="0">
   
	
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">DEPARTAMENTO</font></td>
    <td bgcolor="#F0F0F0"><font color="#000000" size="2">


			<?php 

			//onchange='showUser(this.value)'

$sql = "SELECT * FROM z_sisa_departamentos where provincia like '$q' order by nombre_departamento";
$result = $db->Execute($sql);
echo "<select name=id_departamento[] class='custom-select chosen'  size=1 id =id_departamento onKeyPress='return verif_caracter(this,event)' >";

//echo "<option value='328'>GUAYMALLEN (MENDOZA) - 328</option>";
if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$id_departamento=$result->fields["id_departamento"];
$nombre_departamento=strtoupper($result->fields["nombre_departamento"]);

$provincia=strtoupper($result->fields["provincia"]);

echo"<option value='$id_departamento'> $nombre_departamento ($provincia) - $id_departamento</option>";
$result->MoveNext();}
echo"</select>";
?>


    </font></td>
  </tr>
 


  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">LOCALIDAD</font></td>
    <td bgcolor="#F0F0F0"><font color="#000000" size="2">
  

	  			<?php 
  $sql = "SELECT * FROM z_sisa_localidades where provincia like '$q' order by provincia, departamento, localidad";
$result = $db->Execute($sql);
echo "<select name=id_localidad[] size=1 id =id_localidad class='custom-select chosen'   onKeyPress='return verif_caracter(this,event)'> ";
//echo "<option value='50028020'>GUAYMALLEN (MENDOZA) | 50028020</option>";
if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$id_localidad=$result->fields["id_localidad"];
$localidad=strtoupper($result->fields["localidad"]);
$departamento=strtoupper($result->fields["departamento"]);
$provincia=strtoupper($result->fields["provincia"]);
echo"<option value='$id_localidad'>$localidad ($provincia) | $id_localidad</option>";
$result->MoveNext();}
echo"</select>";
?>



    </font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">GRUPO</font></td>
    <td bgcolor="#F0F0F0"><font color="#000000" size="2">
      <select name="grupo[]" id="grupo[]" class='custom-select chosen'  onkeypress="return verif_caracter(this,event)">
        <option value="189">Estudio de SARS-COV-2 en situaciones especiales (189)</option>
      </select>
    </font><font size="2"><span class="Estilo44">* obligatorio</span></font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">EVENTO</font></td>
    <td bgcolor="#F0F0F0"><font color="#000000" size="2">
      <select name="evento[]" id="evento[]" class='custom-select chosen'   onkeypress="return verif_caracter(this,event)">
        <option value="310">Estudio de SARS-COV-2 en situaciones especiales (310)</option>
      </select>
    </font><font size="2"><span class="Estilo44">* obligatorio</span></font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><font size="2">CLASIF. MANUAL </font></td>
    <td bgcolor="#F0F0F0"><font color="#000000" size="2">
      <select name="manual[]" id="manual" class='custom-select chosen'   onkeypress="return verif_caracter(this,event)">
        <option value="260">Negativo (260)</option>
      </select>
    </font><font size="2"><span class="Estilo44">* obligatorio</span></font></td>
  <tr bordercolor="#FFFFFF">
    <td height="24" bgcolor="#F0F0F0"><!--DWLayoutEmptyCell-->&nbsp;</td>
    <td bgcolor="#F0F0F0"><!--DWLayoutEmptyCell-->&nbsp;</td>
  <tr bordercolor="#FFFFFF">
    <td height="26" colspan="2" valign="top" bgcolor="#B8B8B8"><div align="center">

      

      <input type="Submit" name="Submit" id ="GUARDAR" value="ENVIAR A SISA">
    </div></td>
  <tr>
    <td height="0"></td>
    <td width="442"></td>
  </tr>  
</table>
 
<div id="txtHint"><b></b></div>

</body>

 <script src="../../drivers/assets/js/jquery.min.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
        <script src="../../drivers/assets/js/Select-Search.js"></script>


 

</html>
 <!DOCTYPE html>
<html>
<head>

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
document.getElementById("palabra").focus();
document.getElementById("palabra").selected();
}



function verif_caracter(obj,evt)
{

	evt = (evt) ? evt : event;
	var charCode = (evt.charCode) ? evt.charCode : ((evt.which) ? evt.which : evt.keyCode);
	if (charCode == 13) 

	{
		switch(obj.id)
		{
							
				
				
				
				case "afiliado":
				document.getElementById("prescriptor").focus();
				break;

				case "prescriptor":
				document.getElementById("fecha_orden").focus();
				break;
					
					case "nro_orden":
				document.getElementById("afiliado").focus();
				break;


				case "fecha_orden":
				document.getElementById("autorizacion").focus();
				break;

				case "autorizacion":
				document.getElementById("coseguro").focus();
				break;

				case "coseguro":
				document.getElementById("OK").focus();
				break;

				case "nro_practica":
				document.getElementById("SI").focus();
				break;


				
		}
		return false;
	}
	return true;
}


</script>

</head>
<body>

<?php 
 $usuario = $_REQUEST['usuario'];
 $usuario_grabacion = $_REQUEST['usuario_grabacion'];
?>


 
<form action="buscar_convenida_validacion.php" method="post"  target ="central">


<?php 

   include("../../conexiones/config.inc.php");

$sql = "SELECT * FROM datos_os where nro_os > 999 order by  sigla, nro_os";
$result = $db->Execute($sql);
?>

<select class="custom-select chosen"  style="color: #B9CAF0;" name='nro_os[]' size='1' id ='nro_os'  onKeyPress='return verif_caracter(this,event)'  class ='titulo2' onchange='showUser(this.value)'>

<?php

echo"<option value=''>Seleccione OS</option>";
if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$nro_os=$result->fields["nro_os"];
$sigla=strtoupper($result->fields["sigla"]);
$denominacion=strtoupper($result->fields["denominacion"]);

echo"<option value=$nro_os>($nro_os) $sigla </option>";
$result->MoveNext();
	}
echo"</select>";


?>


   <?php 

/*
$sql = "SELECT * FROM datos_os where nro_os > 999 order by  sigla, nro_os";
$result = $db->Execute($sql);

echo "<div class='styled-select'>";
echo "<select name=nro_os[] size=1 id =nro_os class ='titulo2' onchange='showUser(this.value)'>";
echo"<option value=''>Seleccione OBRA </option>";

if (!$result) die("fallo".$db->ErrorMsg());
while (!$result->EOF) {
$nro_os=$result->fields["nro_os"];
$sigla=strtoupper($result->fields["sigla"]);
echo"<option value=$nro_os>$sigla ($nro_os)</option>";
$result->MoveNext();
	}
echo"</select>";
echo"</div>";*/
?>

<br>


<div id="txtHint"><b></b></div>

<input name="usuario" type="hidden"  value="<?php echo $usuario;?>">
<input name="usuario_grabacion" type="hidden"  value="<?php echo $usuario_grabacion;?>">

<!-- </form> -->
 
</body>

 <script src="../../drivers/assets/js/jquery.min.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
        <script src="../../drivers/assets/js/Select-Search.js"></script>


</html>

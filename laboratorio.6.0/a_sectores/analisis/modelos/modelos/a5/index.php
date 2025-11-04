<?php

//include ("aindex.html");

include ("conexiones/config.inc.php");

$user = $_POST["usuario"];
$pass = $_POST["password"];



 $sql= "select * from usuario where usuario like '$user' and contrasena like '$pass'" ;
$result = $db->Execute($sql);

  $rol=strtoupper($result->fields["rol"]);
  $id=strtoupper($result->fields["id"]);



switch($rol)
	{

		case "ADMIN":{

$usuario = $id;

include ("aindex.php");

break;
}

		case "ABM":{

$usuario = $id;
 
include ("aindex1.html");
 
break;
}

case "":{
session_start ();
session_register ("$user");
session_register ("$pass");
$usuario = $id;
include ("www.bioquimicosmendoza.com.ar");
break;

}


	}

?>



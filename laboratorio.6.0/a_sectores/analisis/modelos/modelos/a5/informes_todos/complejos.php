<?php 

$contador = $contador + 9;

$laboratorio1 = "prosalud";
$laboratorio2 = "montes";
$laboratorio3 = "florida";
$laboratorio4 = "brindar";



 switch ($modelo){
	 case "A":{$a = "../w_".$laboratorio1."/detalle_";break;}
 	 case "B":{$a = "../w_".$laboratorio2."/detalle_";break;}
 	 case "C":{$a = "../w_".$laboratorio3."/detalle_";break;}
 	 case "D":{$a = "../w_".$laboratorio4."/detalle_";break;}
 			 }



     if ($nro_practica == 711) {include ($a."orina711.php");$contador = 1;
}elseif ($nro_practica == 736){ include ($a."parasitologico.php");$contador = 1;
}elseif ($nro_practica == 475){	include ($a."hemograma.php");$contador = 1;
}elseif ($nro_practica == 764){	include ($a."proteinograma.php");$contador = 1;
}elseif ($nro_practica == 413){	include ($a."curva.php");$contador = 1;
}elseif ($nro_practica == 110){	include ($a."bilirrubina.php");$contador = 1;
}elseif ($nro_practica == 13){	include ($a."aglutininas.php");$contador = 1;
}elseif ($nro_practica == 546){	include ($a."ionograma.php");$contador = 1;
}elseif ($nro_practica == 193){ include ($a."creatinina.php");$contador = 1;
}elseif ($nro_practica == 481){	include ($a."hepatograma.php");$contador = 1;
}elseif ($nro_practica == 2734){include ($a."antigeno.php");$contador = 1;
}elseif ($nro_practica == 136){	include ($a."calcio.php");$contador = 1;
}elseif ($nro_practica == 363){	include ($a."orina.php");$contador = 1;
}elseif ($nro_practica == 654){	include ($a."magnesio.php");$contador = 1;
}elseif ($nro_practica == 767){	include ($a."proteinuria.php");$contador = 1;
}elseif ($nro_practica == 35){	include ($a."antibiograma.php");$contador = 1;
}elseif ($nro_practica == 105){	include ($a."bacteriologica.php");$contador = 1;
}elseif ($nro_practica == 547){	include ($a."urinario.php");$contador = 1;
}elseif ($nro_practica == 171){	include ($a."coagulograma.php");$contador = 1;
}elseif ($nro_practica == 615){	include ($a."lipidograma.php");$contador = 1;
}elseif ($nro_practica == 911){ include ($a."urocultivo.php");$contador = 1;
}elseif ($nro_practica == 1553){include ($a."widal.php");$contador = 1;
}elseif ($nro_practica == 186){	include ($a."coombs.php");$contador = 1;
}elseif ($nro_practica == 911){	include ($a."urocultivo.php");$contador = 1;

}




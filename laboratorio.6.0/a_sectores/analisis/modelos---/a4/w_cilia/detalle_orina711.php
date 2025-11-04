<?php


//$pdf->AddPage();

$pdf->Ln();

 $sql11="select * from detalle_orina where cod_grabacion = $cod_grabacion and nro_practica = $nro_practica";
$result11 = $db->Execute($sql11);


$valor=strtoupper($result11->fields["valor"]);
$referencia=strtoupper($result11->fields["referencia"]);


$densidad=$result11->fields["densidad"];
$color=$result11->fields["color"];
$aspecto=$result11->fields["aspecto"];
$sedimento=$result11->fields["sedimento"];
$reaccion=$result11->fields["reaccion"];
$proteinas=$result11->fields["proteinas"];
$glucosa=$result11->fields["glucosa"];
$biliares=$result11->fields["biliares"];
$cetonicos=$result11->fields["cetonicos"];
$hemoglobina=$result11->fields["hemoglobina"];
$epiteliales=$result11->fields["epiteliales"];
$leucocito=$result11->fields["leucocito"];
$piocitos=$result11->fields["piocitos"];
$hematies=$result11->fields["hematies"];
$cilindros=$result11->fields["cilindros"];
$mucus=$result11->fields["mucus"];
$uratos=$result11->fields["uratos"];
$observaciones_orina =$result11->fields["observaciones"];

$nitritos=$result11->fields["nitritos"];
$otros=$result11->fields["otros"];
$uratos1=$result11->fields["uratos1"];

 $sql11="select * from convenio_practica where cod_practica =  $nro_practica";
$result11 = $db->Execute($sql11);


$nombre_practica=strtoupper($result11->fields["practica"]);
$unidad=$result11->fields["unidad"];

$tamanio = 11;
$pdf->SetFont($letra,'BI',$tamanio);
$pdf->Cell(40,10,$nombre_practica);


$pdf->ln();

$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,"EXAMEN FISICO",0);     

$pdf->Cell(60,10,"",0); 
$pdf->Cell(40,10,"EXAMEN QUIMICO",0);
$pdf->SetFont($letra,'',$tamanio);


$pdf->Ln();
// $pdf->line(10,45,200,45);

$pdf->Cell(40,10,"Densidad a 25°:  ",0);     


$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$densidad,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(35,10,"Proteinas: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,10,$proteinas,0);     
$pdf->Ln(); 

$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(40,10,"Color: ",0);     

$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$color,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(35,10,"Glucosa: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,10,$glucosa,0);     
$pdf->Ln(); 

$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(40,10,"Aspecto: ",0);     

$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$aspecto,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(35,10,"Pig. Biliares: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,10,$biliares,0);     
$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(40,10,"Sedimento: ",0);     

$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$sedimento,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(35,10,"Cuerpos Cetónicos: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,10,$cetonicos,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Ln(); 

$pdf->Cell(40,10,"Reacción: ",0);     

$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$reaccion,0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(35,10,"Hemoglobina: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,10,$hemoglobina,0);     
$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
      


$pdf->Cell(40,10,"",0);
$pdf->Cell(50,10,"",0); 
$pdf->Cell(35,10,"Nitritos: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(20,10,$nitritos,0);     
$pdf->Ln(); 

$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(0,10,"EXAMEN MICROSCOPICO DEL SEDIMENTO",0,0,'C');
$pdf->SetFont($letra,'',$tamanio);

$pdf->Ln(); 


IF ($epiteliales == ""){$epiteliales = "No contiene";}
IF ($leucocito == ""){$leucocito = "No contiene";}
IF ($piocitos == ""){$piocitos = "No contiene";}
IF ($hematies == ""){$hematies = "No contiene";}
IF ($cilindros == ""){$cilindros = "No contiene";}
IF ($mucus == ""){$mucus = "No contiene";}
IF ($uratos == ""){$uratos = "No contiene";}



//$pdf->line(10,78,200,78);
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Celulas Epiteliales: ",0); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(40,10,$epiteliales,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Leucocitos: ",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$leucocito,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Piocitos (pl. de pus): ",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$piocitos,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Hematies: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$hematies,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Cilindros: ",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$cilindros,0);


$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Mucus: ",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$mucus,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Cristales de Oxalato de Calcio: ",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$uratos,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Otros Cristales: ",0); 
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(40,10,$uratos1,0);

$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(60,10,"Otros Elementos: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$otros,0); 


if ($observaciones != ""){
$pdf->Ln(); 
$pdf->SetFont($letra,'',$tamanio);
$pdf->Cell(80,10,"Observaciones: ",0);
$pdf->SetFont($letra,'B',$tamanio);
$pdf->Cell(50,10,$observaciones_orina,0); 

}


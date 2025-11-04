<?php
$nro_paciente;
require('../../../drivers/fpdf/fpdf.php');
require('../../../drivers/fpdf/mc_table.php');
include("../../../conexiones/config.inc.php");

   function fecha_argentina($input)
    {

$di = substr($input,8,2);
$me = substr($input,5,2);
$an = substr($input,0,4);

$fecha_terminada = $di."/".$me."/".$an;

return $fecha_terminada;

	}



 function CalculaEdad( $fecha ) {
    list($Y,$m,$d) = explode("-",$fecha);
    return( date("md") < $m.$d ? date("Y")-$Y-1 : date("Y")-$Y );
}


$usuario= $_REQUEST['usuario'];
 $sql="select * from informe where id = 3";
$result = $db->Execute($sql);
$caratula=strtoupper($result->fields["caratula"]);
$hoja=strtoupper($result->fields["hoja"]);
$firma=strtoupper($result->fields["firma"]);
$letra = "ARIAL";


$sql="select * from datos_principales  where id = 3";
$result = $db->Execute($sql);
$nombre_laboratorio=strtoupper($result->fields["nombre_laboratorio"]);
$direccion=strtoupper($result->fields["direccion"]);
$localidad=strtoupper($result->fields["localidad"]);
$telefono=strtoupper($result->fields["telefono"]);
$mail=$result->fields["mail"];


$ren1 = $direccion." ".$localidad." ".$telefono;
$ren2 = $mail;


class PDF2 extends FPDF
{

    var $nroPac;
//Page header
function Header()
{
    //Logo

	$a = "5x3 freixas.jpg";
	$a = "blanco.jpg";

$this->SetY(3);
  $this->Image('../../../logos/'.$a,170,2,40);
//$this->SetTextColor(50,60,100); 
    //times bold 15
$this->SetFont($letra,'',9);

//$this->Image('../../../logos/'.$a,170,2,40);



$this->setY(12);
$this->setx(30);
$this->Cell(40,5,'Paciente: '.$this->getNombre());
$this->setx(100);
$this->Cell(40,5,'Nº Protocolo: '.$this->getPaciente());
$this->setx(170);
$this->Cell(40,5,'Fecha: '.$this->getFecha());

$this->line(30,20,190,20);
$this->line(30,20.2,190,20.2);


$this->Sety(25);
$this->Setx(150);

}

function Footer()
{
    // Go to 1.5 cm from bottom
    $this->SetY(-15);
    // Select Arial italic 8
    $this->SetFont('Arial','I',8);
    // Print centered page number



$this->SETX(30);
$this->line(30,130,190,130);
$this->line(30,130.2,190,130.2);



    $this->Cell(0,5,'BELGRANO 1007 - CIUDAD MENDOZA');

 $this->SETX(150);
	    $this->Cell(0,5,'TELEFONO: (0261)423-4244');
}


function setPaciente($nropac) {
    $this->nroPac = $nropac;
}

function getPaciente() {
    return $this->nroPac;
}


function setFecha($nrofec) {
    $this->nroFec = $nrofec;
}

function getFecha() {
    return $this->nroFec;
}

function setNombre($nom) {
    $this->nroNom = $nom;
}

function getNombre() {
    return $this->nroNom;
}

function setRenglon($ren) {
    $this->nroRen= $ren;
}

function getRenglon() {
    return $this->nroRen;
}






function setRenglon2($ren2) {
    $this->nroRen2= $ren2;
}

function getRenglon2() {
    return $this->nroRen2;
}



function setAfiliado($afi) {
    $this->nroAfi= $afi;
}

function getAfiliado() {
    return $this->nroAfi;
}


function setObra($obr) {
    $this->nroObra= $obr;
}

function getObra() {
    return $this->nroObr;
}








 



var $widths;
var $aligns;

function SetWidths($w)
{
	//Set the array of column widths
	$this->widths=$w;
}

function SetAligns($a)
{
	//Set the array of column alignments
	$this->aligns=$a;
}

function Row($data)
{
	//Calculate the height of the row
	$nb=0;
	for($i=0;$i<count($data);$i++)
		$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
	$h=5*$nb;
	//Issue a page break first if needed
	$this->CheckPageBreak($h);
	//Draw the cells of the row
	for($i=0;$i<count($data);$i++)
	{
		$w=$this->widths[$i];
		$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
		//Save the current position
		$x=$this->GetX();
		$y=$this->GetY();
		//Draw the border
//		$this->Rect($x,$y,$w,$h);
		//Print the text
		$this->MultiCell($w,5,$data[$i],0,$a);
		//Put the position to the right of the cell
		$this->SetXY($x+$w,$y);
	}
	//Go to the next line
	$this->Ln($h);
}


function Row_i($data)
{
	//Calculate the height of the row
	$nb=0;
	for($i=0;$i<count($data);$i++)
		$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
	$h=5*$nb;
	//Issue a page break first if needed
	$this->CheckPageBreak($h);
	//Draw the cells of the row
	for($i=0;$i<count($data);$i++)
	{
		$w=$this->widths[$i];
		$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
		//Save the current position
		$x=$this->GetX();
		$y=$this->GetY();
		//Draw the border
//		$this->Rect($x,$y,$w,$h);
		//Print the text
		$this->MultiCell($w,5,$data[$i],0,$a);
		//Put the position to the right of the cell
		$this->SetXY($x+$w,$y);
	}
	//Go to the next line
	$this->Ln($h);
}



function CheckPageBreak($h)
{
	//If the height h would cause an overflow, add a new page immediately
	if($this->GetY()+$h>$this->PageBreakTrigger)
		$this->AddPage($this->CurOrientation);
}

function NbLines($w,$txt)
{
	//Computes the number of lines a MultiCell of width w will take
	$cw=&$this->CurrentFont['cw'];
	if($w==0)
		$w=$this->w-$this->rMargin-$this->x;
	$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
	$s=str_replace("\r",'',$txt);
	$nb=strlen($s);
	if($nb>0 and $s[$nb-1]=="\n")
		$nb--;
	$sep=-1;
	$i=0;
	$j=0;
	$l=0;
	$nl=1;
	while($i<$nb)
	{
		$c=$s[$i];
		if($c=="\n")
		{
			$i++;
			$sep=-1;
			$j=$i;
			$l=0;
			$nl++;
			continue;
		}
		if($c==' ')
			$sep=$i;
		$l+=$cw[$c];
		if($l>$wmax)
		{
			if($sep==-1)
			{
				if($i==$j)
					$i++;
			}
			else
				$i=$sep+1;
			$sep=-1;
			$j=$i;
			$l=0;
			$nl++;
		}
		else
			$i++;
	}
	return $nl;
}

}

//Instanciation of inherited class
$pdf=new PDF2('L','mm',$hoja); 
$pdf->SetDisplayMode(80,'default'); 

//$pdftest=new PDF2();
$pdf->AliasNbPages();
//$pdf->AddPage();
$pdf->SetFont($letra,'',12);

$sql = "SELECT * FROM archivos";
$result = $db->Execute($sql);
$id=$result->fields["id"];


$sql="select * from pacientes where nro_paciente = $nro_paciente";
$result = $db->Execute($sql);
$no=$result->fields["nombre"];


$domicilio = $direccion." - ".$localidad." - ".$telefono;
$sql="select * from pacientes where nro_paciente = $nro_paciente";
$result = $db->Execute($sql);

$nro_paciente=$result->fields["nro_paciente"];
$nombre1=strtoupper($result->fields["nombre"]);
$nro_os=$result->fields["nro_os"];
$nro_afiliado=$result->fields["nro_afiliado"];
$apellido=strtoupper($result->fields["apellido"]);

 $nombre_completo = $apellido." ".$nombre1;
$nombre_completo = substr($nombre_completo,0,40);


$nro_paciente=$result->fields["nro_paciente"];
$nombre=$result->fields["nombre"];
$apellido=$result->fields["apellido"];
 $fecha_nacimiento=$result->fields["fecha_nacimiento"];
 $sexo=$result->fields["sexo"];
 
	  

IF ($fecha_nacimiento == "0000-00-00"){
$edad = "SIN CARGAR";
}ELSE{
$edad = calculaEdad($fecha_nacimiento);
}



$sql1="select * from datos_os where nro_os = '$nro_os'";
$result1 = $db->Execute($sql1);
$nombre_os=strtoupper($result1->fields["sigla"]);

/*$dia = substr($fecha_grabacion,8,2);
$mes= substr($fecha_grabacion,5,2);
$anio = substr($fecha_grabacion,0,4);

echo $fecha_mostrar = $dia."/".$mes."/".$anio;
*/



$sql2="select * from ordenes where cod_grabacion = $cod_grabacion";
$result2 = $db->Execute($sql2);

 $nombre_medico=strtoupper($result2->fields["nombre_medico"]);





$pdf->setPaciente($cod_grabacion);
$pdf->setFecha($fecha_mostrar);
$pdf->setNombre($nombre_completo);


$pdf->setObra($nombre_os);

$pdf->setAfiliado($nro_afiliado);




$pdf->setRenglon($ren1);
$pdf->setRenglon2($ren2);

if ($caratula == "SI"){

$pdf->AddPage();


$v = "blanco.jpg";
$pdf->SetY(20);
  $pdf->Image('../../../logos/'.$v,10,2,220);

 
$pdf->SetFont($letra,'',25);
$pdf->Cell(190,5,'LABORATORIO BIOQUÍMICO',0,1,'C');
 $pdf->line(30,28,190,28);
  $pdf->line(30,28.2,190,28.2);
$pdf->Ln();
$pdf->Ln();
//$pdf->SetX(30);
$pdf->SetFont($letra,'',12);
$pdf->Cell(200,3,'Dr. FABIO DALESSANDRO - Dr. JORGE AGBO - Dr. CARLOS BUSTOS',0,1,'C');
$pdf->Ln();

$pdf->Line(30, 53, 30, 95); // VERT
 $pdf->line(30,53,190,53); // HORIZONTAL
$pdf->Line(190, 53, 190, 95); // VERT
 $pdf->line(30,95,190,95);// HORIZONTAL


$pdf->SetFont($letra,'B',12);
$pdf->Cell(190,5,'BIOQUIMICOS',0,1,'C');
$pdf->Ln();
$pdf->SetX(30);
$pdf->Cell(190,5,'',0,1,'C');
$pdf->SetX(30);
$pdf->SetFont($letra,'',10);
$pdf->Cell(160,5,'ANALISIS PERTENECIENTE A:',0,1,'C');

$pdf->Ln();
$pdf->SetX(30);
$pdf->SetFont($letra,'B',12);
$pdf->Cell(160,6,$nombre_completo,0,1,'C');

$nombre = substr($nombre,0,22);

$nombre_medico = substr($nombre_medico,0,22);

$dia1 = substr($fecha_mostrar,0,2);
$mes1 = substr($fecha_mostrar,3,2);
 $anio1 = substr($fecha_mostrar,6,4);



 switch ($mes1){
	 case "01":{$periodo = "ENERO";break;}
	 case "02":{$periodo = "FEBRERO";break;}
	 case "03":{$periodo = "MARZO";break;}
	 case "04":{$periodo = "ABRIL";break;}
	 case "05":{$periodo = "MAYO";break;}
	 case "06":{$periodo = "JUNIO";break;}
	 case "07":{$periodo = "JULIO";break;}
	 case "08":{$periodo = "AGOSTO";break;}
	 case "09":{$periodo = "SETIEMBRE";break;}
	 case "10":{$periodo = "OCTUBRE";break;}
 	 case "11":{$periodo = "NOVIEMBRE";break;}
 	 case "12":{$periodo = "DICIEMBRE";break;}

 }



$pdf->SetFont('ARIAL','',9);
//Table with 20 rows and 4 columns
$pdf->SetWidths(array(60,120));
$pdf->Setx(60);
srand(microtime()*1000000);

$pdf->Setx(60);
$pdf->Row(array('SOLICITADO POR: Dr. '.$nombre_medico));
$pdf->Setx(60);
$pdf->Row(array('MENDOZA, '.$dia1." de ".$periodo." de ".$anio1));

$pdf->Setx(60);
$pdf->Row(array('OBRA SOCIAL '.$nombre_os, 'PROTOCOLO: Nº '.$cod_grabacion));

$pdf->Ln();
$pdf->Ln();

$pdf->SetFont('ARIAL','',8);
//Table with 20 rows and 4 columns
$pdf->SetWidths(array(60,80));

srand(microtime()*1000000);

$pdf->Setx(60);
$pdf->Row(array('ANALISIS CLINICOS','ANALISIS BACTERIOLOGICOS'));
$pdf->Setx(60);
$pdf->Row(array('ELECTROFORESIS','DOSAJES HORMONALES'));
$pdf->Setx(60);
$pdf->Row(array('DOSAJE DE DROGAS','ESTUDIOS TIROIDEOS'));
$pdf->Setx(60);
$pdf->Row(array('MARCADORES TUMORALES','ANTIGENO PROSTATICO'));
$pdf->Setx(60);
$pdf->Row(array('INMUNOLOGIA','ALERGIAS'));


}




#echo $pdftest->getPaciente();
//for($i=1;$i<=40;$i++)
//    $pdftest->Cell(0,10,'Printing line number '.$i,0,1);


//$pdf=new PDF('L','mm',$hoja); 

$pdf->SetFont($letra,'',11);
//$contador = 1;
include ("simple.php");
//$contador = 1;
//include ("modulos.php");

//include ("complejos.php");





/// fin

if ($firma == "SI"){
include ("firma.php");
}





$pdf->Output();


// 428-7755
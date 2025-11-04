<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

<?php
$nro_paciente;

include("../../../conexiones/config.inc.php");
include ("../../../drivers/phpqrcode/qrlib.php");

function encrypt($text,$key,$iv,$bit_check) {
$text_num =str_split($text,$bit_check);
$text_num = $bit_check-strlen($text_num[count($text_num)-1]);
for ($i=0;$i<$text_num; $i++) {$text = $text . chr($text_num);}
$cipher = mcrypt_module_open(MCRYPT_TRIPLEDES,'','ecb','');
mcrypt_generic_init($cipher, $key, $iv);
$decrypted = mcrypt_generic($cipher,$text);
mcrypt_generic_deinit($cipher);
return base64_encode($decrypted);
}

function decrypt($encrypted_text,$key,$iv,$bit_check){
$cipher = mcrypt_module_open(MCRYPT_TRIPLEDES,'','ecb','');
mcrypt_generic_init($cipher, $key, $iv);
$decrypted = mdecrypt_generic($cipher,base64_decode($encrypted_text));
mcrypt_generic_deinit($cipher);
$last_char=substr($decrypted,-1);
for($i=0;$i<$bit_check-1; $i++){
if(chr($i)==$last_char){
 $decrypted=substr($decrypted,0,strlen($decrypted)-$i);
 break;
    }
}
return $decrypted;
}


$key = "1234567890123456ABCDEFGH";// 24 bit Key
$iv = "";// 8 bit IV
$input = "IA000001";// text to encrypt
$bit_check=0;// bit amount for diff algor.
 
$hoy = date("Ymdhms");
$hoy1 = date("ymdhms");
$aleatorio=rand(10000000,99999999);


$var_pszUser =  "IA007563";
$var_pszPwd =  "IA007563";
$var_pszMsgType = "SI";

$encriptado= encrypt($cod_grabacion,$key,$iv,$bit_check);
//$desencriptado_var_pszUser= decrypt($cod_grabacion,$key,$iv,$bit_check);



$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'temp/';
  

    if (!file_exists($PNG_TEMP_DIR))
        mkdir($PNG_TEMP_DIR);
    
    
 
  $cod_grabacion;
  $filename = $PNG_TEMP_DIR.$cod_grabacion.'.png';
  
 
    $errorCorrectionLevel = 'L';
       $matrixPointSize = 4;
 $leer="http://www.labfast.com.ar/laboratorio.4.0/a_sectores/qr/modelos/elegir_modelos_qr.php?sfdds_eredfgrtyddsd3ffs_ered34ffs_eredf=466787&&cod_grabacion="."$cod_grabacion&&nro_paciente="."$nro_paciente&&fecha_grabacion="."$fecha_grabacion&&modulo="."$modulo&&usuario="."$usuario";

     // $filename = $PNG_TEMP_DIR.'test'.md5($_REQUEST['data'].'|'.$errorCorrectionLevel.'|'.$matrixPointSize).'.png';
      
		QRcode::png($leer, $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
      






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

 ?>
 


<div class="card">


  <div class="card-body">
    <h3 class="card-title">ACUERDO FRONTERIZO<img src="../../qr/logo_abm.jpg" width="94" height="62" alt="ABM"></h5>
	<h5 class="card-title"><p>PROTOCOLO INFORMES COVID-19 </p></h5>
    <p class="card-text"><p>LABORATORIO: BIOQ. JUAN MANUEL ARAMBURO</p>
	    <p class="card-text"><p>Mat. N°: 1201</p>
		<p class="card-text"><p>Laboratorio HABILITADO por </p>
		<p class="card-text"><p>Asociación Bioquímica de Mendoza</p>
		<p class="card-text"><p>para la realización de estudios Covid-19 </p>
  </div>


  <ul class="list-group list-group-flush">
    <li class="list-group-item">An item</li>
    <li class="list-group-item">A second item</li>
    <li class="list-group-item">A third item</li>
  </ul>
 
 
   <?php echo '<img src="../../qr/modelos/a5/w_labfast_a4/'.$PNG_WEB_DIR.basename($filename).'" width="200" height="200">';?> 



</div>


 


 

<?php
/*
$a = "logo_abm.jpg";
$this->Image('../../../a_sectores/qr/'.$a,160,10,45);


$a = $this->getPaciente();
$a = $a.".png";	

$this->Image('../../../a_sectores/qr/modelos/a5/w_labfast_a4/temp/'.$a,10,4,30);

$this->SetFont($letra,'BIU',10);
$this->SetY(5);
$this->setx(50);
$this->Cell(40,5,'ACUERDO FRONTERIZO PROTOCOLO INFORMES COVID-19');


 $this->SetFont($letra,'BI',9);

	$this->SetY(12);
$this->setx(50);
$this->Cell(180,5,'LABORATORIO DE BIOQ. JUAN MANUEL ARAMBURO - Mat. N°: 1201','0','C');

 $this->SetFont($letra,'',9);
	$this->SetY(17);
$this->setx(50);
$this->Cell(40,5,'Este laboratorio se encuentra HABILITADO por la Asociación');

$this->SetY(22);
$this->setx(50);
$this->Cell(40,5,'Bioquímica de Mendoza y realizó el curso en el programa SISA ');

$this->SetY(27);
$this->setx(50);
$this->Cell(40,5,'para la realización de estudios Covid-19');

//$this->SetTextColor(50,60,100); 
    //times bold 15
$this->SetFont($letra,'',9);




$this->line(10,35,200,35);
$this->line(10,55,200,55);

$this->setY(38);
$this->setx(10);
$this->Cell(40,5,'Paciente: '.$this->getNombre());
$this->setx(100);
$this->Cell(40,5,'Nº Protocolo: '.$this->getPaciente());
$this->ln();
$this->setx(10);
$this->Cell(40,5,'Medico: '.$this->getAfiliado());
$this->setx(100);
$this->Cell(40,5,$this->getDni());

$this->ln();
$this->Cell(40,5,'Fecha: '.$this->getFecha());
$this->ln();




$this->Sety(60);
$this->Setx(150);


}


 



function Footer()
{
    // Go to 1.5 cm from bottom
    $this->SetY(-15);
    // Select Arial italic 8
    $this->SetFont('Arial','I',8);
    // Print centered page number




$this->line(10,270,200,270);

    $this->Cell(0,5,'DORREGO 1003 - DORREGO - MENDOZA - TEL: (0261) 4320870  Cel.: (261)-5598824',0,0,'L');
 $this->ln();
	    $this->Cell(0,5,'jmaramburo@hotmail.com '.$this->PageNo(),0,0,'L');
}

function setPaciente($nropac) {
    $this->nroPac = $nropac;
}

function getPaciente() {
    return $this->nroPac;
}


function setDni($nrodni) {
    $this->nroDni = $nrodni;
}

function getDni() {
    return $this->nroDni;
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

$hoja = "A4";
//Instanciation of inherited class


//$pdf=new PDF2('P','mm',array(100,150)); 

$pdf=new PDF2('P','mm','A4'); 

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
$domicilio_paciente = $direccion." - ".$localidad." - ".$telefono;

  $sql="select * from pacientes where nro_paciente = $nro_paciente";
$result = $db->Execute($sql);

$nro_paciente=$result->fields["nro_paciente"];
$nombre1=strtoupper($result->fields["nombre"]);
$nro_os=$result->fields["nro_os"];
$nro_afiliado=$result->fields["nro_afiliado"];
$apellido=strtoupper($result->fields["apellido"]);
$nro_documento=$result->fields["nro_documento"];

$tipo_doc=$result->fields["tipo_doc"];

 $nombre_completo1 = $apellido." ".$nombre1;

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

 
$sql2="select * from ordenes where cod_grabacion = $cod_grabacion";
$result2 = $db->Execute($sql2);

 $nombre_medico=strtoupper($result2->fields["nombre_medico"]);



$pdf->Image($filename,50,50,50, 'C');

$pdf->setDni($tipo_doc.": ".$nro_documento);
$pdf->setPaciente($cod_grabacion);
$pdf->setFecha($fecha_mostrar);
$pdf->setNombre($nombre_completo1);


$pdf->setObra($nombre_os);

$pdf->setAfiliado($nombre_medico);




$pdf->setRenglon($ren1);
$pdf->setRenglon2($ren2);

//$pdf->Image($cod_grabacion.".png",60,4,95);
//$a = "14031.png";
// $pdf->Image('../../../logos/'.$a,60,4,95);



 
$pdf->SetFont($letra,'',11);
 
include ("simple.php");
 

 



$pdf->Output();


 
<?php
require('config.php');
$tipo       = $_FILES['dataCliente']['type'];
$tamanio    = $_FILES['dataCliente']['size'];
$archivotmp = $_FILES['dataCliente']['tmp_name'];
$lineas     = file($archivotmp);

$i = 0;

foreach ($lineas as $linea) {
    $cantidad_registros = count($lineas);
    $cantidad_regist_agregados =  ($cantidad_registros - 1);

    if ($i != 0) {

        $datos = explode(";", $linea);
       
        $cat                = !empty($datos[0])  ? ($datos[0]) : '';
		$grado                = !empty($datos[1])  ? ($datos[1]) : '';
        $blqa               = !empty($datos[2])  ? ($datos[2]) : '';
        $gpo               = !empty($datos[3])  ? ($datos[3]) : '';
        $linea             = !empty($datos[4])  ? ($datos[4]) : '';
        $nest              = !empty($datos[5])  ? ($datos[5]) : '';
        $cdcu              = !empty($datos[6])  ? ($datos[6]) : '';
        $tip              = !empty($datos[7])  ? ($datos[7]) : '';
        $cre              = !empty($datos[8])  ? ($datos[8]) : '';
        $prog              = !empty($datos[9])  ? ($datos[9]) : '';
        $ncu              = !empty($datos[10])  ? ($datos[10]) : '';
        $ap              = !empty($datos[11])  ? ($datos[11]) : '';
        $hi              = !empty($datos[12])  ? ($datos[12]) : '';
        $hf              = !empty($datos[13])  ? ($datos[13]) : '';
        $nombre              = !empty($datos[14])  ? ($datos[14]) : '';
        $fop              = !empty($datos[15])  ? ($datos[15]) : '';
        $nop              = !empty($datos[16])  ? ($datos[16]) : '';
        $doc              = !empty($datos[17])  ? ($datos[17]) : '';
        $niv              = !empty($datos[18])  ? ($datos[18]) : '';
        $dir              = !empty($datos[19])  ? ($datos[19]) : '';
        $tel              = !empty($datos[20])  ? ($datos[20]) : '';
        $nh              = !empty($datos[21])  ? ($datos[21]) : '';
        $docen              = !empty($datos[22])  ? ($datos[22]) : '';
        $val              = !empty($datos[23])  ? ($datos[23]) : '';
        $ncon              = !empty($datos[24])  ? ($datos[24]) : '';
        $vig              = !empty($datos[25])  ? ($datos[25]) : '';
        $se              = !empty($datos[26])  ? ($datos[26]) : '';
        $estado              = !empty($datos[27])  ? ($datos[27]) : '';
        $pro              = !empty($datos[28])  ? ($datos[28]) : '';
       
       
if( !empty($doc) ){
    $checkemail_duplicidad = ("SELECT doc FROM maya WHERE doc='".($doc)."' ");
            $ca_dupli = mysqli_query($con, $checkemail_duplicidad);
            $cant_duplicidad = mysqli_num_rows($ca_dupli);
        }   

//No existe Registros Duplicados
if ( $cant_duplicidad == 0 ) { 

$insertarData = "INSERT INTO maya( 
   cat,
   grado,
   blqa,
   gpo,
   linea,
   nest,
   cdcu,
   tip,
   cre,
   prog,
   ncu,
   ap,
   hi,
   hf,
   nombre,
   fop,
   nop,
   doc,
   niv,
   dir,
   tel,
   nh,
   docen,
   val,
   ncon,
   vig,
   se,
   estado,
   pro
) VALUES(
    '$cat',
    '$grado',
    '$blqa',
    '$gpo',
    '$linea',
    '$nest',
    '$cdcu',
    '$tip',
    '$cre',
    '$prog',
    '$ncu',
    '$ap',
    '$hi',
    '$hf',
    '$nombre',
    '$fop',
    '$nop',
    '$doc',
    '$niv',
    '$dir',
    '$tel',
    '$nh',
    '$docen',
    '$val',
    '$ncon',
    '$vig',
    '$se',
    '$estado',
    '$pro'
    
)";
mysqli_query($con, $insertarData);
        
} 
/**Caso Contrario actualizo el o los Registros ya existentes*/
else{
    $updateData =  ("UPDATE maya SET 
        cat='" .$cat. "',
		grado='" .$grado. "',
        blqa='" .$blqa. "',
        gpo='" .$gpo. "',
        linea='" .$linea. "',
        nest='" .$nest. "',
        cdcu='" .$cdcu. "',
        tip='" .$tip. "',
        cre='" .$cre. "',
        prog='" .$prog. "',
        ncu='" .$ncu. "',
        ap='" .$ap. "',
        hi='" .$hi. "',
        hf='" .$hf. "',
        nombre='" .$nombre. "',
        fop='" .$fop. "',
        nop='" .$nop. "',
        doc='" .$doc. "',
        niv='" .$niv. "',
        dir='" .$dir. "',
        tel='" .$tel. "',
        nh='" .$nh. "',
        docen='" .$docen. "',
        val='" .$val. "',
        ncon='" .$ncon. "',
        vig='" .$vig. "',
        se='" .$se. "',
        estado='" .$estado. "',
        pro='" .$pro. "'
	
    ");
    $result_update = mysqli_query($con, $updateData);
    } 
  }

 $i++;
}

?>
<P>EXCEL CARGADO CORRECTAMENTE</P>
<a href="crudar.php">ATRAS </a>
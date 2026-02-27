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
       
        $doc                = !empty($datos[0])  ? ($datos[0]) : '';
        $nombre                = !empty($datos[1])  ? ($datos[1]) : '';
    $direccion               = !empty($datos[2])  ? ($datos[2]) : '';
    $telefono               = !empty($datos[3])  ? ($datos[3]) : '';
    $password             = !empty($datos[4])  ? ($datos[4]) : '';
    $status              = !empty($datos[5])  ? ($datos[5]) : '';
       
       
if( !empty($doc) ){
    $checkemail_duplicidad = ("SELECT doc FROM docentes WHERE doc='".($doc)."' ");
            $ca_dupli = mysqli_query($con, $checkemail_duplicidad);
            $cant_duplicidad = mysqli_num_rows($ca_dupli);
        }   

//No existe Registros Duplicados
if ( $cant_duplicidad == 0 ) { 

$insertarData = "INSERT INTO docentes( 
   doc,
            nombre,
            direccion,
            telefono,
            password,
            status
) VALUES(
    '$doc',
                '$nombre',
                '$direccion',
                '$telefono',
                '$password',
                '$status'
    
)";
mysqli_query($con, $insertarData);
        
} 
/**Caso Contrario actualizo el o los Registros ya existentes*/
else{
    $updateData =  ("UPDATE docentes SET 
        doc='" .$doc. "',
		direccion='" .$direccion. "',
        telefono='" .$telefono. "',
        password='" .$password. "',
        status='" .$status. "'
	
    ");
    $result_update = mysqli_query($con, $updateData);
    } 
  }

 $i++;
}

?>
<P>EXCEL CARGADO CORRECTAMENTE</P>
<a href="gestor.php">ATRAS </a>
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
       
        $id_curso                = !empty($datos[0])  ? ($datos[0]) : '';
        $ncurso                = !empty($datos[1])  ? ($datos[1]) : '';
    
       
       
if( !empty($ncurso) ){
    $checkemail_duplicidad = ("SELECT ncurso FROM t_mundo WHERE ncurso='".($ncurso)."' ");
            $ca_dupli = mysqli_query($con, $checkemail_duplicidad);
            $cant_duplicidad = mysqli_num_rows($ca_dupli);
        }   

//No existe Registros Duplicados
if ( $cant_duplicidad == 0 ) { 

$insertarData = "INSERT INTO t_mundo( 
   id_curso,
            ncurso
) VALUES(
    '$id_curso',
                '$ncurso'
    
)";
mysqli_query($con, $insertarData);
        
} 
/**Caso Contrario actualizo el o los Registros ya existentes*/
else{
    $updateData =  ("UPDATE t_mundo SET 
        id_curso='" .$id_curso. "',
		ncurso='" .$ncurso. "'
	
    ");
    $result_update = mysqli_query($con, $updateData);
    } 
  }

 $i++;
}

?>
<P>EXCEL CARGADO CORRECTAMENTE</P>
<a href="materias.php">ATRAS </a>
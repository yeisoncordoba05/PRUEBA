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
       
    $insertar = "INSERT INTO docentes( 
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
        mysqli_query($con, $insertar);
    }

      echo '<div>'. $i. "). " .$linea.'</div>';
    $i++;
}


  echo '<p style="text-aling:center; color:#333;">Total de Registros: '. $cantidad_regist_agregados .'</p>';

?>

<a href="gestor.php">Atras</a>
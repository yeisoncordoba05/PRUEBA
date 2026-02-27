<?php
	include("bdi/abrir_conexion.php");
	 
	 	if(isset($_POST['buscar']))
    { 
    	$niv = $_POST['niv'];
    	$valores = array();
    	$valores['existe'] = "0";

    	//CONSULTAR
		  $resultados = mysqli_query($conexion,"SELECT * FROM $tabla_db1 WHERE niv = '$niv'");
		  while($consulta = mysqli_fetch_array($resultados))
		  {
		  	$valores['existe'] = "1"; //Esta variable no la usamos en el vídeo (se me olvido, lo siento xD). Aqui la uso en la linea 97 de registro.php
		  	$valores['docen'] = $consulta['docen'];	    
		  }
		  sleep(1);
		  $valores = json_encode($valores);
			echo $valores;
    }

    if(isset($_POST['guardar']))
    { 
    	$niv = $_POST['niv'];
    	$docen = $_POST['docen'];

    	//CONSULTAR
		  $resultados = mysqli_query($conexion,"SELECT * FROM $tabla_db1 WHERE niv = '$niv'");
		  while($consulta = mysqli_fetch_array($resultados))
		  {
		    $existe = "1";
		  }

		  

    }
	
  include("bdi/cerrar_conexion.php");
?>


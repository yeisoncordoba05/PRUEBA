<?php
	include("bdd/abrir_conexion.php");
	 
	 	if(isset($_POST['buscar']))
    { 
    	$doc = $_POST['doc'];
    	$valores = array();
    	$valores['existe'] = "0";

    	//CONSULTAR
		  $resultados = mysqli_query($conexion,"SELECT * FROM $tabla_db1 WHERE doc = '$doc'");
		  while($consulta = mysqli_fetch_array($resultados))
		  {
		  	$valores['existe'] = "1"; 
		  	$valores['nombre'] = $consulta['nombre'];
		  	$valores['direccion'] = $consulta['direccion'];
		  	$valores['telefono'] = $consulta['telefono'];		
			$valores['password'] = $consulta['password'];
		  }
		  sleep(1);
		  $valores = json_encode($valores);
			echo $valores;
    }

    if(isset($_POST['guardar']))
    { 
    	$doc = $_POST['doc'];
    	$nombre = $_POST['nombre'];
    	$dir = $_POST['dir'];
    	$tel = $_POST['tel'];
		$pro = $_POST['pro'];
    	$existe = "0";

    	//CONSULTAR
		  $resultados = mysqli_query($conexion,"SELECT * FROM $tabla_db1 WHERE doc = '$doc'");
		  while($consulta = mysqli_fetch_array($resultados))
		  {
		    $existe = "1";
		  }

		  

    }
	
  include("bdd/cerrar_conexion.php");
?>


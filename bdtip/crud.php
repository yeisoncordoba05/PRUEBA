<?php
include_once '../bdtip/conexion.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$fop = (isset($_POST['fop'])) ? $_POST['fop'] : '';  
$nop = (isset($_POST['nop'])) ? $_POST['nop'] : ''; 
$ncon = (isset($_POST['ncon'])) ? $_POST['ncon'] : '';  
$estado = (isset($_POST['estado'])) ? $_POST['estado'] : ''; 




$opcion = (isset($_POST['opcion'])) ? $_POST['opcion'] : '';
$user_id = (isset($_POST['user_id'])) ? $_POST['user_id'] : '';


switch($opcion){
    case 1:
        $consulta = "INSERT INTO usuarioss ( fop, nop, ncon,estado ) VALUES( '$fop', '$nop', '$ncon','$estado' ) ";			
        $resultado = $conexion->prepare($consulta);
        $resultado->execute(); 
        
        $consulta = "SELECT * FROM usuarioss ORDER BY user_id DESC LIMIT 1";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);       
        break;    
    case 2:        
        $consulta = "UPDATE usuarioss SET    fop='$fop', nop='$nop', ncon='$ncon',estado='$estado' WHERE user_id='$user_id' ";		
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();        
        
        $consulta = "SELECT * FROM usuarioss WHERE user_id='$user_id' ";       
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 3:        
        $consulta = "DELETE FROM usuarioss WHERE user_id='$user_id' ";		
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();                           
        break;
    case 4:    
        $consulta = "SELECT * FROM usuarioss";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();        
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
}

print json_encode($data, JSON_UNESCAPED_UNICODE);//envio el array final el formato json a AJAX
$conexion=null;
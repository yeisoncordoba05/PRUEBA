<?php
include_once '../bdpriv/conexion.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$usuario = (isset($_POST['usuario'])) ? $_POST['usuario'] : '';
$password = (isset($_POST['password'])) ? $_POST['password'] : '';
$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : ''; 
$correo = (isset($_POST['correo'])) ? $_POST['correo'] : ''; 
$last_session = (isset($_POST['last_session'])) ? $_POST['last_session'] : ''; 
$activacion = (isset($_POST['activacion'])) ? $_POST['activacion'] : ''; 
$token = (isset($_POST['token'])) ? $_POST['token'] : '';
$token_password = (isset($_POST['token_password'])) ? $_POST['token_password'] : '';
$password_request = (isset($_POST['password_request'])) ? $_POST['password_request'] : ''; 
$id_tipo = (isset($_POST['id_tipo'])) ? $_POST['id_tipo'] : ''; 



$opcion = (isset($_POST['opcion'])) ? $_POST['opcion'] : '';
$id = (isset($_POST['id'])) ? $_POST['id'] : '';


switch($opcion){
    case 1:
        $consulta = "INSERT INTO usuarios (usuario, password, nombre, correo, last_session, activacion, token, token_password, password_request, id_tipo) VALUES('$usuario', '$password', '$nombre', '$correo', '$last_session', '$activacion', '$token', '$token_password', '$password_request', '$id_tipo' ) ";			
        $resultado = $conexion->prepare($consulta);
        $resultado->execute(); 
        
        $consulta = "SELECT * FROM usuarios ORDER BY id DESC LIMIT 1";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);       
        break;    
    case 2:        
        $consulta = "UPDATE usuarios SET usuario='$usuario', password='$password', nombre='$nombre', correo='$correo', last_session='$last_session', activacion='$activacion', token='$token', token_password='$token_password', password_request='$password_request', id_tipo='$id_tipo' WHERE id='$id' ";		
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();        
        
        $consulta = "SELECT * FROM usuarios WHERE id='$id' ";       
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 3:        
        $consulta = "DELETE FROM usuarios WHERE id='$id' ";		
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();                           
        break;
    case 4:    
        $consulta = "SELECT * FROM usuarios";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();        
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
}

print json_encode($data, JSON_UNESCAPED_UNICODE);//envio el array final el formato json a AJAX
$conexion=null;
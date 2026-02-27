<?php
include_once '../bd/conexion.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$cat = (isset($_POST['cat'])) ? $_POST['cat'] : '';
$grado = (isset($_POST['grado'])) ? $_POST['grado'] : '';
$blqa = (isset($_POST['blqa'])) ? $_POST['blqa'] : ''; 
$gpo = (isset($_POST['gpo'])) ? $_POST['gpo'] : ''; 
$linea = (isset($_POST['linea'])) ? $_POST['linea'] : ''; 
$nest = (isset($_POST['nest'])) ? $_POST['nest'] : ''; 
$cdcu = (isset($_POST['cdcu'])) ? $_POST['cdcu'] : '';
$tip = (isset($_POST['tip'])) ? $_POST['tip'] : '';
$cre = (isset($_POST['cre'])) ? $_POST['cre'] : ''; 
$prog = (isset($_POST['prog'])) ? $_POST['prog'] : ''; 
$ncu = (isset($_POST['ncu'])) ? $_POST['ncu'] : '';
$ap = (isset($_POST['ap'])) ? $_POST['ap'] : ''; 
$hi = (isset($_POST['hi'])) ? $_POST['hi'] : ''; 
$hf = (isset($_POST['hf'])) ? $_POST['hf'] : '';  
$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : '';  
$fop = (isset($_POST['fop'])) ? $_POST['fop'] : '';  
$nop = (isset($_POST['nop'])) ? $_POST['nop'] : ''; 
$doc = (isset($_POST['doc'])) ? $_POST['doc'] : ''; 
$niv = (isset($_POST['niv'])) ? $_POST['niv'] : ''; 
$dir = (isset($_POST['dir'])) ? $_POST['dir'] : ''; 
$tel = (isset($_POST['tel'])) ? $_POST['tel'] : ''; 
$nh = (isset($_POST['nh'])) ? $_POST['nh'] : ''; 
$docen = (isset($_POST['docen'])) ? $_POST['docen'] : '';
$val = (isset($_POST['val'])) ? $_POST['val'] : ''; 
$ncon = (isset($_POST['ncon'])) ? $_POST['ncon'] : '';  
$vig = (isset($_POST['vig'])) ? $_POST['vig'] : ''; 
$se = (isset($_POST['se'])) ? $_POST['se'] : ''; 
$estado = (isset($_POST['estado'])) ? $_POST['estado'] : ''; 
$pro = (isset($_POST['pro'])) ? $_POST['pro'] : ''; 


$opcion = (isset($_POST['opcion'])) ? $_POST['opcion'] : '';
$user_id = (isset($_POST['user_id'])) ? $_POST['user_id'] : '';


switch($opcion){
    case 1:
        $consulta = "INSERT INTO maya (cat, grado, blqa, gpo, linea, nest, cdcu, tip, cre, prog, ncu, ap, hi, hf, nombre, fop, nop, doc, niv, dir, tel, nh, docen, val, ncon, vig, se, estado, pro ) VALUES('$cat', '$grado', '$blqa', '$gpo', '$linea', '$nest', '$cdcu', '$tip', '$cre', '$prog', '$ncu', '$ap', '$hi', '$hf', '$nombre', '$fop', '$nop', '$doc', '$niv', '$dir', '$tel', '$nh', '$docen', '$val', '$ncon', '$vig', '$se', '$estado', '$pro' ) ";			
        $resultado = $conexion->prepare($consulta);
        $resultado->execute(); 
        
        $consulta = "SELECT * FROM maya ORDER BY user_id DESC LIMIT 1";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);       
        break;    
    case 2:        
        $consulta = "UPDATE maya SET cat='$cat', grado='$grado', blqa='$blqa', gpo='$gpo', linea='$linea', nest='$nest', cdcu='$cdcu', tip='$tip', cre='$cre', prog='$prog', ncu='$ncu', ap='$ap', hi='$hi', hf='$hf', nombre='$nombre', fop='$fop', nop='$nop', doc='$doc', niv='$niv', dir='$dir', tel='$tel', nh='$nh', docen='$docen', val='$val', ncon='$ncon', vig='$vig', se='$se', estado='$estado', pro='$pro' WHERE user_id='$user_id' ";		
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();        
        
        $consulta = "SELECT * FROM maya WHERE user_id='$user_id' ";       
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 3:        
        $consulta = "DELETE FROM maya WHERE user_id='$user_id' ";		
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();                           
        break;
    case 4:    
        $consulta = "SELECT * FROM maya";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();        
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
}

print json_encode($data, JSON_UNESCAPED_UNICODE);//envio el array final el formato json a AJAX
$conexion=null;
<?php

require 'funcs/conexion.php';
require 'funcs/funcs.php';

$errors = array();

if(!empty($_POST))
{
	$email = $mysqli->real_escape_string($_POST['email']);

	if(!isEmail($email))
	{
		$errors[] = "Debe ingresar un correo electronico valido";

	}
		if(emailExiste($email))
		{
			$user_id = getValor('id', 'correo', $email);
			$nombre = getValor('nombre', 'correo', $email);

			$token = generaTokenPass($user_id);

			$url = 'http://'.$_SERVER["SERVER_NAME"].'/PRUEBA/cambia_pass.php?user_id='.$user_id.'&token='.$token;

					$asunto = 'Recuperar Password - Sistema de usuarios';
					$cuerpo = "Hola $nombre: <br /><br />Se ha solicitado la recuperacion de la contraseña. <br/><br/> Para continuar con el proceso dale click al siguiente enlace: <a href='$url'>Cambiar Password</a>";

					if(enviarEmail($email, $nombre, $asunto, $cuerpo))
					{
						echo "Hemos enviado un correo electronico a la dirección $email para restablecer la contraseña.<br />";
						echo "<a href='index.php' >Iniciar Sesión</a>";
						exit;

					}else {
						$errors [] = "Erro al enviar email";
					}

		}else {
			$errors[] = "No existe el correo electronico";
		}
	
}
	
?>




<!DOCTYPE html>
<html lang="en">
<head>

<title> HIRING (Recuperar Password) </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="contrato.png" rel="shortcut icon">
        <link href="css/style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
        
		<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estil.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">

	<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<title>Recuperar Password</title>
		<link rel="stylesheet" href="css/bootstrap.min.css" >
		<link rel="stylesheet" href="css/bootstrap-theme.min.css" >
		<script src="js/bootstrap.min.js" ></script>

    


    <style>

body{
    font-family: Arial;
}


#main-contain{
    padding-top: 140px;
    text-align: center;
} 



</style>


</head>

<body>
    <header>
        <nav>
            <a href="welcome.php">Atras</a>
        </nav>
       
    </header>

    <div class="container">    
			<div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">                    
				<div class="panel panel-info" >
					<div class="panel-heading">
						<div class="panel-title">Recuperar Password</div>
						<div style="float:right; font-size: 80%; position: relative; top:-10px"><a href="index.php">Iniciar Sesi&oacute;n</a></div>
					</div>     
					
					<div style="padding-top:30px" class="panel-body" >
						
						<div style="display:none" id="login-alert" class="alert alert-danger col-sm-12"></div>
						
						<form id="loginform" class="form-horizontal" role="form" action="<?php $_SERVER['PHP_SELF']; ?>" method="POST" autocomplete="off">
							
							<div style="margin-bottom: 25px" class="input-group">
								<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
								<input id="email" type="email" class="form-control" name="email" placeholder="email" required>                                        
							</div>
							
							<div style="margin-top:10px" class="form-group">
								<div class="col-sm-12 controls">
									<button id="btn-login" type="submit" class="btn btn-success">Enviar</a>
								</div>
							</div>
							
							<div class="form-group">
								<div class="col-md-12 control">
									<div style="border-top: 1px solid#888; padding-top:15px; font-size:85%" >
										No tiene una cuenta! <a href="registro.php">Registrate aquí</a>
									</div>
								</div>
							</div>    
						</form>
						<?php echo resultBlock($errors); ?>
					</div>                     
				</div>  
			</div>
		</div>

	

    <div id="main-contain"> 
    <a href=""></a>
    </div>

    <footer>
        <div class="contenedor-footer">
            <div class="content-foo">
                <h4>Sede principal Quibdó</h4>
                <p> Uniclaretiana - Fundación Universitaria Claretiana</p>
            </div>
            <div class="content-foo">
                <h4>Dirección</h4>
                <p>Cl. 20 #7-70, Quibdó, Chocó</p>
            </div>
        </div>
    
    </footer>
    
</body>

</html>





























		
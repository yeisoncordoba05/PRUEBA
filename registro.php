<?php
	
	require 'funcs/conexion.php';
	require 'funcs/funcs.php';
	
	$errors = array();

	if(!empty($_POST))
	{
		$nombre = $mysqli ->real_escape_string($_POST['nombre']);
		$usuario = $mysqli ->real_escape_string($_POST['usuario']);
		$password = $mysqli ->real_escape_string($_POST['password']);
		$con_password = $mysqli ->real_escape_string($_POST['con_password']);
		$email = $mysqli ->real_escape_string($_POST['email']);
		$captcha = $mysqli ->real_escape_string($_POST['g-recaptcha-response']);
		$activo = 0;
		$tipo_usuario = 2;
		$secret = '6Lf2160iAAAAAMPcwdGks7aYgHPUamTONElzG4rd';

		if(!$captcha){

			$errors[] = "por favor verifica rl captcha";
		}

		if(isNull($nombre, $usuario, $password, $con_password, $email))
		{
			$errors[] = "Debe llenar todos los campos";
		}

		if(!isEmail($email))
		{
			$errors[] = "Dirección de correo invalida";
		}

		if(!validaPassword($password, $con_password))
		{
			$errors[] = "Las contraseñas no coinciden";
		}

		if(usuarioExiste($usuario))
		{
			$errors[] = "El nombre de usuario $usuario ya existe";
		}

		if(emailExiste($email))
		{
			$errors[] = "El correo electronico $email ya existe";
		}
		
		if(count($errors) == 0)
		{
			$response = file_get_contents(
				"https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$captcha");

			$arr = json_decode($response, TRUE);

			if($arr['success'])
			{
				$pass_hash = hashPassword($password);
				$token = generateToken();

				$registro = registraUsuario($usuario, $pass_hash, $nombre, $email, $activo, $token, $tipo_usuario);

				if($registro > 0)
				{
					$url = 'http://'.$_SERVER["SERVER_NAME"].'/PRUEBA/activar.php?id='.$registro.'&val='.$token;

					$asunto = 'Activar cuenta - Sistema de usuarios';
					$cuerpo = "Estimado $nombre: Para continuar con el proceso de registro, es indispensable de click en la siguiente liga <a href='$url' >Activar Cuenta</a>";

					
					if (enviarEmail($email, $nombre, $asunto, $cuerpo)){

						echo "para registrarse entre a: $email";

						echo "<br><a href='index.php' >Iniciar Sesion</a>";
						exit;
						
					} else{
						$errors[] = "Error al enviar email";
					}

				} else{
					$errors[] = "Error al Registrar";
				}

			} else{
				$errors[] = 'Error al comprobar Captcha';
			}


		}

	}
	
	
?>



<!DOCTYPE html>
<html lang="en">
<head>

<title> HIRING (Registro) </title>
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
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Registro</title>
		
		<link rel="stylesheet" href="css/bootstrap.min.css" >
		<link rel="stylesheet" href="css/bootstrap-theme.min.css" >
		<script src="js/bootstrap.min.js" ></script>
		<script src='https://www.google.com/recaptcha/api.js'></script>

    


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
            <a href="inicio.php">Atras</a>
        </nav>
       
    </header>

	
	<div class="container">
			<div id="signupbox" style="margin-top:50px" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
				<div class="panel panel-info">
					<div class="panel-heading">
						<div class="panel-title">Reg&iacute;strate</div>
						<div style="float:right; font-size: 85%; position: relative; top:-10px"><a id="signinlink" href="index.php">Iniciar Sesi&oacute;n</a></div>
					</div>  
					
					<div class="panel-body" >
						
						<form id="signupform" class="form-horizontal" role="form" action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" autocomplete="off">
							
							<div id="signupalert" style="display:none" class="alert alert-danger">
								<p>Error:</p>
								<span></span>
							</div>
							
							<div class="form-group">
								<label for="nombre" class="col-md-3 control-label">Nombre:</label>
								<div class="col-md-9">
									<input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php if(isset($nombre)) echo $nombre; ?>" required >
								</div>
							</div>
							
							<div class="form-group">
								<label for="usuario" class="col-md-3 control-label">Usuario</label>
								<div class="col-md-9">
									<input type="text" class="form-control" name="usuario" placeholder="Usuario" value="<?php if(isset($usuario)) echo $usuario; ?>" required>
								</div>
							</div>
							
							<div class="form-group">
								<label for="password" class="col-md-3 control-label">Password</label>
								<div class="col-md-9">
									<input type="password" class="form-control" name="password" placeholder="Password" required>
								</div>
							</div>
							
							<div class="form-group">
								<label for="con_password" class="col-md-3 control-label">Confirmar Password</label>
								<div class="col-md-9">
									<input type="password" class="form-control" name="con_password" placeholder="Confirmar Password" required>
								</div>
							</div>
							
							<div class="form-group">
								<label for="email" class="col-md-3 control-label">Email</label>
								<div class="col-md-9">
									<input type="email" class="form-control" name="email" placeholder="Email" value="<?php if(isset($email)) echo $email; ?>" required>
								</div>
							</div>
							
							<div class="form-group">
								<label for="captcha" class="col-md-3 control-label"></label>
								<div class="g-recaptcha col-md-9" data-sitekey="6Lf2160iAAAAABE-wBldLwtGz873GO6zbWkgl8nZ"></div>
							</div>
							
							<div class="form-group">                                      
								<div class="col-md-offset-3 col-md-9">
									<button id="btn-signup" type="submit" class="btn btn-info"><i class="icon-hand-right"></i>Registrar</button> 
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










														
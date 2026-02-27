<?php
	session_start();
	require 'funcs/conexion.php';
	require 'funcs/funcs.php';

	$errors = array();
	if(!empty($_POST))
	{
		$usuario = $mysqli ->real_escape_string($_POST['usuario']);
		$password = $mysqli ->real_escape_string($_POST['password']);

		if (isNullLogin($usuario, $password))
		{
			$errors[] = "Debe llenar los campos";
		}

		$errors[] = login($usuario, $password);

	}	
	
?>








<!DOCTYPE html>
<html lang="en">
<head>

<title> HIRING (Iniciar Sesion) </title>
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
		<title>Login</title>
		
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
            <a href="inicio.php">Atras</a>
        </nav>
       
    </header>

    
	<div class="container">    
			<div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">                    
				<div class="panel panel-info" >
					<div class="panel-heading">
						<div class="panel-title">Iniciar Sesi&oacute;n</div>
						<div style="float:right; font-size: 100%; position: relative; top:-18px"><a href="recupera.php">¿Se te olvid&oacute; la contraseña?</a></div>
					</div>     
					
					<div style="padding-top:30px" class="panel-body" >
						
						<div style="display:none" id="login-alert" class="alert alert-danger col-sm-12"></div>
						
						<form id="loginform" class="form-horizontal" role="form" action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" autocomplete="off">
							
							<div style="margin-bottom: 25px" class="input-group">
								<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
								<input id="usuario" type="text" class="form-control" name="usuario" value="" placeholder="usuario o email" required>                                        
							</div>
							
							<div style="margin-bottom: 25px" class="input-group">
								<span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
								<input id="password" type="password" class="form-control" name="password" placeholder="password" required>
							</div>
							
							<div style="margin-top:10px" class="form-group">
								<div class="col-sm-12 controls">
									<button id="btn-login" type="submit" class="btn btn-success">Iniciar Sesi&oacute;n</a>
								</div>
							</div>
							
							<div class="form-group">
								<div class="col-md-12 control">
									<div style="border-top: 1px solid#888; padding-top:15px; font-size:105%" >
										No tiene una SSSS cuenta! <a href="registro.php">Registrate aquí</a>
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













					
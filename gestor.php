<?php
	
	session_start();
	require 'funcs/conexion.php';
	require 'funcs/funcs.php';

	if(!isset($_SESSION["id_usuario"])){
		header("location: index.php");
	}

	$idUsuario = $_SESSION['id_usuario'];
	$sql = "SELECT id, nombre FROM usuarios WHERE id = '$idUsuario'";
	$result = $mysqli->query($sql);

    $tipo_usuario = $_SESSION['tipo_usuario'];
	
	$row = $result->fetch_assoc();
	
?>

<?php if($tipo_usuario == 1) { ?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>HIRING (Registro de datos) </title>
        <link href="contrato.png" rel="shortcut icon">
        <link rel="stylesheet" href="../csss/fontawesome-all.min.css">

<link rel="stylesheet" href="../csss/estilo.css">
<link rel="stylesheet" href="../csss/es.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css">
  <link rel="stylesheet" type="text/css" href="cssi/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="cssi/cssGenerales.css">
        <link rel="shortcut icon" href="img/contrato.png" type="image/x-icon">
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>


        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Facturación</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>

        <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="#" />  
    <title>DataTables</title>
      
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <!-- CSS personalizado --> 
    <link rel="stylesheet" href="main.css">  
      
      
    <!--datables CSS básico-->
    <link rel="stylesheet" type="text/css" href="assets/datatables/datatables.min.css"/>
    <!--datables estilo bootstrap 4 CSS-->  
    <link rel="stylesheet"  type="text/css" href="assets/datatables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css">    
      
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">  

      
    
    
        
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <style>
      

        .menu-btn {
            border-radius: 48px;
            border: 0.5px solid lightgrey;
            font-size: 0.9em;
            padding: 6px 34px;
            background-color: white;
        }

        .menu {
            padding-top: 0px;
            z-index: 200;
            margin-top: 4px;
            background-color: white;
            position: absolute;
        }

        .menu-option {
            padding: 6px 20px 6px;
        }
        
        #overlay {
            position: absolute;
            top: 0px;
            left: 0px;
            width: 100%;
            height: 100%;
            z-index: 100;
        }
    </style>




	</head>
   


    <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link" href="principal.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Inicio</a
							>

                            
                            <div>
                    <a class="nav-link" href="crud.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Crear maya manual</a
							>
                    </div> 
                    
                    
                    <div>
                    <a class="nav-link" href="crudar.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                subir archivo excel de maya </a
							>
                    </div>  

                    <?php if($tipo_usuario == 1) { ?>
                    <div>
                    <a class="nav-link" href="gestor.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Registro docente</a
							>
                    </div>  

                    
							
                    <div>
                    <a class="nav-link" href="indexx.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Gestor de archivos</a
							>
                    </div>  
                    
                    <div>
                    <a class="nav-link" href="precio.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Registrar costo de horas</a
							>
                    </div>  


                    

                    <div>
                    <a class="nav-link" href="materias.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Agregar materias</a
							>
                    </div>  

                    <div>
                    <a class="nav-link" href="privilegios.php"
							><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Privilegios de usuario</a
							>
                    </div> 

                    <?php } ?>


					
                    
                    
				</nav>
			</div>

        </head>
        <body class="sb-nav-fixed">
            <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
                <a class="navbar-brand" href="principal.php">HIRING</a><button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button
                ><!-- Navbar Search-->
                <!--<form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
                    <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" />
                    <div class="input-group-append">
                    <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                    </div>
                </form>-->
                <!-- Navbar-->
                <ul class="navbar-nav ml-auto mr-0 mr-md-3 my-2 my-md-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo ($row['nombre']); ?><i class="fas fa-user fa-fw"></i></a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="logout.php">Salir</a>
                        </div>
                    </li>
                </ul>
            </nav>


            <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
            <script src="js/scripts.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
            <script src="assets/demo/chart-area-demo.js"></script>
            <script src="assets/demo/chart-bar-demo.js"></script>
            <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
            <script src="assets/demo/datatables-demo.js"></script>


        </body>

        
                <div id="layoutSidenav_content">

                    <main>
                        <div class="container-fluid">
                            <h1 class="mt-4">Registro de Docentes</h1>
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active">Ingrese los datos</li>
                            </ol>
                            
                            
                        </div>
                        <header>
        <h3 class='text-center'></h3>
        </header>    
        
        <div class="container">
        <div class="row">
            <div class="col-lg-12">            
            <button id="btnNuevo" type="button" class="btn btn-info" data-toggle="modal"><i class="material-icons">library_add</i></button>  
            
            <a class="btn btn-primary" href="exceldoc.php">BAJAR EXCEL
       <i class="fa fa-table" aria-hidden="true"></i>
       </a>

       <form action="recibe_excel_validandodoc.php" method="POST" enctype="multipart/form-data"/>
        <div class="file-input text-center">
            <input  type="file" name="dataCliente" id="file-input" class="file-input__input" required="required"/>
            <label class="file-input__label" for="file-input">
              <i class="zmdi zmdi-upload zmdi-hc-2x"></i>
              <span>Elegir Archivo Excel</span></label
            >
            <input type="submit" name="subir" class="btn-enviar" value="Subir Excel"/>
          </div>
     
      </form>

            </div>    
        </div>    
    </div>    
        <br>  
        <div class="container caja"> 
            <div class="row">
                <div class="col-lg-12">
                <div class="table-responsive">   
   
                <table id="tablaUsuarios" class="table table-striped table-bordered table-condensed" style="width:115%" >
                    <thead class="text-center">
                        <tr>
                            <th>Id</th>
                            <th>Identificacion</th>
                            <th>Nombre</th>                                
                            <th>Correo electronico</th>  
                            <th>Celular</th>
                            <th>Profesión</th>
                            <th>dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>                           
                    </tbody>        
                </table>                    
                </div>
                </div>
            </div>  
        </div>   
        <script src="js/jquery.min.js"></script>
<script src="'js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $(window).load(function() {
            $(".cargando").fadeOut(1000);
        });      
});
</script>

        

    <!--Modal para CRUD-->
<div class="modal fade" id="modalCRUD" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
        <form id="formUsuarios">    
            <div class="modal-body">
                <div class="row">
				<div class="col-lg-6">
                    <div class="form-group">
                    <label for="" class="col-form-label">CC</label>
                    <input type="text" class="form-control" id="tel" required>
                    </div>
                    </div>
                    <div class="col-lg-6">
                    <div class="form-group">
                    <label for="" class="col-form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" required>
                    </div> 
                    </div>    
                </div>
                <div class="row"> 
                    <div class="col-lg-6">
                    <div class="form-group">
                    <label for="" class="col-form-label">Correo electronico</label>
                    <input type="text" class="form-control" id="direccion" required>
                    </div>               
                    </div>
                    <div class="col-lg-6">
                    <div class="form-group">
                    <label for="" class="col-form-label">Celular</label>
                    <input type="text" class="form-control" id="telefono" required>
                    </div>
                    </div>  
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                        <label for="" class="col-form-label">Profesión</label>
                        <input type="text" class="form-control" id="password">
                        </div>
                    </div>    
                    <div class="col-lg-4">    
                        <div class="form-group">
                        <label for="" class="col-form-label">Dirección</label>
                        <input type="text" class="form-control" id="status">
                        </div>            
                    </div>    




                    
                </div>                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                <button type="submit" id="btnGuardar" class="btn btn-dark">Guardar</button>
            </div>
        </form>    
        </div>
    </div>
</div>  

    <script src="jss/jquery.min.js"></script>
<script src="'jss/popper.min.js"></script>
<script src="jss/bootstrap.min.js"></script>

    


    <script>
        function dropDown(event) {
            event.target.parentElement.children[1].classList.remove("d-none");
            document.getElementById("overlay").classList.remove("d-none");
        }
        function hide(event) {
            var items = document.getElementsByClassName('menu');
            for (let i = 0; i < items.length; i++) {
                items[i].classList.add("d-none");
            }
            document.getElementById("overlay").classList.add("d-none");
        }
    </script>   

        
        <!-- jQuery, Popper.js, Bootstrap JS -->
        <script src="assets/jquery/jquery-3.3.1.min.js"></script>
        <script src="assets/popper/popper.min.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        
        <!-- datatables JS -->
        <script type="text/javascript" src="assets/datatables/datatables.min.js"></script>    
        
        <script type="text/javascript" src="mainn.js"></script>  





                    </main>
                    <footer class="py-4 bg-light mt-auto">
                        <div class="container-fluid">
                            <div class="d-flex align-items-center justify-content-between small">
                                <div class="text-muted">Uniclaretiana - Fundación Universitaria Claretiana</div>
                                <div>
                                    <a href="#">Dirección</a>
                                    &middot;
                                    <a href="#">Cl. 20 #7-70, Quibdó, Chocó</a>
                                </div>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>
        
	
</html>




<?php } ?>


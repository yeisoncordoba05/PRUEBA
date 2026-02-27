<!doctype html>
<html lang="en">
  <head>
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
  </head>
    
  <body> 
     <header>
     <h3 class='text-center'></h3>
     </header>    
      
    <div class="container">
        <div class="row">
            <div class="col-lg-12">            
            <button id="btnNuevo" type="button" class="btn btn-info" data-toggle="modal"><i class="material-icons">library_add</i></button>    
            </div>    
        </div>    
    </div>    
    <br>  

    <div class="container caja">
        <div class="row">
            <div class="col-lg-12">
            <div class="table-responsive">        
                <table id="tablaUsuarios" class="table table-striped table-bordered table-condensed" style="width:100%" >
                    <thead class="text-center">
                        <tr>
                            <th>User_Id</th>
                            <th>CAT</th>
                            <th>GRADO</th>                                
                            <th>BLOQUE ACA</th>  
                            <th>GRUPO</th>
                            <th>DOCENTE L</th>
                            <th>N ESTU</th>
                            <th>CD CURSO</th>
                            <th>N CURSO</th>
                            <th>CREDITOS</th>
                            <th>T DOCENTE</th>
                            <th>T VINCU</th>
                            <th>APL PAGO</th>
                            <th>NIVEL</th>
                            <th>IDENTI</th>
                            <th>NOMBRE</th>
                            <th>CORREO</th>
                            <th>PROFESION</th>
                            <th>CELULAR</th>
                            <th>SESION </th>
                            <th>HORA I</th>
                            <th>HORA F</th>
                            <th>N HORAS</th>
                            <th>V PAGAR</th>
                            <th>FECHA OP</th>
                            <th>NUMERO OP</th>
                            <th>N CONTRATO</th>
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
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">CAT</label>
                    <input type="text" class="form-control" id="cat">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">GRADO</label>
                    <input type="text" class="form-control" id="grado">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">BLOQUE ACA</label>
                    <input type="text" class="form-control" id="blqa">
                    </div> 
                    </div>  

                </div>

                <div class="row">
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">GRUPO</label>
                    <input type="text" class="form-control" id="gpo">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">DOCENTE L</label>
                    <input type="text" class="form-control" id="linea">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">N ESTU</label>
                    <input type="text" class="form-control" id="nest">
                    </div> 
                    </div>  

                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">CD CURSO</label>
                    <input type="text" class="form-control" id="cdcu">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">N CURSO</label>
                    <input type="text" class="form-control" id="ncu">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">CREDITOS</label>
                    <input type="text" class="form-control" id="cre">
                    </div> 
                    </div>  
                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">T DOCENTE</label>
                    <input type="text" class="form-control" id="docen">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">T VINCU</label>
                    <input type="text" class="form-control" id="tip">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">APL PAGO</label>
                    <input type="text" class="form-control" id="ap">
                    </div> 
                    </div>  
                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">NIVEL</label>
                    <input type="text" class="form-control" id="niv">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">IDENTI</label>
                    <input type="text" class="form-control" id="doc">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">NOMBRE</label>
                    <input type="text" class="form-control" id="nombre">
                    </div> 
                    </div>  
                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">CORREO</label>
                    <input type="text" class="form-control" id="dir">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">PROFESION</label>
                    <input type="text" class="form-control" id="pro">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">CELULAR</label>
                    <input type="text" class="form-control" id="tel">
                    </div> 
                    </div>  
                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">SESION</label>
                    <input type="text" class="form-control" id="se">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">HORA I</label>
                    <input type="text" class="form-control" id="hi">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">HORA F</label>
                    <input type="text" class="form-control" id="hf">
                    </div> 
                    </div>  
                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">N HORAS</label>
                    <input type="text" class="form-control" id="nh">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">V PAGAR</label>
                    <input type="text" class="form-control" id="val">
                    </div> 
                    </div>  
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">FECHA OP</label>
                    <input type="text" class="form-control" id="fop">
                    </div> 
                    </div>  
                </div>

                <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">NUMERO OP</label>
                    <input type="text" class="form-control" id="nop">
                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="" class="col-form-label">N CONTRATO</label>
                    <input type="text" class="form-control" id="ncon">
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
      
    <!-- jQuery, Popper.js, Bootstrap JS -->
    <script src="assets/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/popper/popper.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
      
    <!-- datatables JS -->
    <script type="text/javascript" src="assets/datatables/datatables.min.js"></script>    
     
    <script type="text/javascript" src="main.js"></script>  
    
    
  </body>
</html>

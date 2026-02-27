<?php

require_once ("_db.php");
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=MALLA_DOCENTES2023.xls");
?>


<table id="tablaUsuarios" class="table table-striped table-bordered table-condensed" style="width:148%"  >
                        <thead class="text-center" >
                            <tr>
                            <th >Identificacion</th>
                            <th>Nombre</th>                                
                            <th>Correo electronico</th>  
                            <th>Celular</th>
                            <th>Profesion</th>
                            <th>Direccion </th>
                            
                                     
                            </tr>
</thead>
<tbody>

<?php

$conexion=mysqli_connect("localhost","root","","login");               
$SQL="SELECT docentes.user_id , docentes.doc, docentes.nombre, docentes.direccion, docentes.telefono,
docentes.password, docentes.status FROM docentes
";
$dato = mysqli_query($conexion, $SQL);

if($dato -> num_rows >0){
while($fila=mysqli_fetch_array($dato)){

?>
<tr>
<td><?php echo $fila['doc']; ?></td>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['direccion']; ?></td>
<td><?php echo $fila['telefono']; ?></td>
<td><?php echo $fila['password']; ?></td>
<td><?php echo $fila['status']; ?></td>






<?php
}

}

<?php

require_once ("_db.php");
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=MALLA_MATERIAS2023.xls");
?>


<table id="tablaUsuarios" class="table table-striped table-bordered table-condensed" style="width:148%"  >
                        <thead class="text-center" >
                            <tr>
                            <th >Id_curso</th>
                            <th>n_curso</th>                                
                            
                            
                                     
                            </tr>
</thead>
<tbody>

<?php

$conexion=mysqli_connect("localhost","root","","login");               
$SQL="SELECT t_mundo.id_curso , t_mundo.ncurso FROM t_mundo
";
$dato = mysqli_query($conexion, $SQL);

if($dato -> num_rows >0){
while($fila=mysqli_fetch_array($dato)){

?>
<tr>
<td><?php echo $fila['id_curso']; ?></td>
<td><?php echo $fila['ncurso']; ?></td>







<?php
}

}

<?php

require_once ("_db.php");
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=MALLA_ACADEMICA2023.xls");
?>


<table id="tablaUsuarios" class="table table-striped table-bordered table-condensed" style="width:148%"  >
                        <thead class="text-center" >
                            <tr>
                            <th >ANO</th>
                            <th>SEMESTRE</th>                                
                            <th>C PORGRAMA</th>  
                            <th>C CAT</th>
                            <th>NIVEL</th>
                            <th>BLOQUE</th>
                            <th>ID GRUPO</th>
                            <th >N ESTUDIANTES</th>
                            <th>C CURSO</th>
                            <th>MODALIDAD</th>
                            <th>NOMBRE_DEL_CURSO</th>
                            <th>CREDITOS</th>
                            <th>FECHA I</th>
                            <th>FECHA FIN</th>
                            <th>NOMBRE_DOCENTE</th>
                            <th>T VINCULACION</th>
                            <th>APL PAGO</th>
                            <th>IDENTIFICACION</th>
                            <th>NIV ACADEMICO</th>
                            <th>CORREO_ELECTRONICO</th>
                            <th>TELEFONO</th>
                            <th>CANT HORAS</th>
                            <th>COSTO HORAS</th>
                            <th>V_PAGAR</th>
                            <th>FECHA OP</th>
                            <th>NUMERO OP</th>
                            <th>N CONTRATO</th>
                            <th>ESTADO</th>
                            <th>PROFESION</th>
                            
                                     
                            </tr>
</thead>
<tbody>

<?php

$conexion=mysqli_connect("localhost","root","","login");               
$SQL="SELECT maya.user_id , maya.cat, maya.grado, maya.blqa, maya.gpo,
maya.linea, maya.nest, maya.cdcu, maya.tip, maya.cre, maya.prog, maya.ncu, maya.ap, maya.hi, maya.hf, maya.nombre, maya.fop, maya.nop, maya.doc, maya.niv, maya.dir, maya.tel, maya.nh, maya.docen, maya.val, maya.ncon, maya.vig, maya.se, maya.estado, maya.pro FROM maya
";
$dato = mysqli_query($conexion, $SQL);

if($dato -> num_rows >0){
while($fila=mysqli_fetch_array($dato)){

?>
<tr>
<td><?php echo $fila['cat']; ?></td>
<td><?php echo $fila['grado']; ?></td>
<td><?php echo $fila['blqa']; ?></td>
<td><?php echo $fila['gpo']; ?></td>
<td><?php echo $fila['linea']; ?></td>
<td><?php echo $fila['nest']; ?></td>
<td><?php echo $fila['cdcu']; ?></td>
<td><?php echo $fila['tip']; ?></td>
<td><?php echo $fila['cre']; ?></td>
<td><?php echo $fila['prog']; ?></td>
<td><?php echo $fila['ncu']; ?></td>
<td><?php echo $fila['ap']; ?></td>
<td><?php echo $fila['hi']; ?></td>
<td><?php echo $fila['hf']; ?></td>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['fop']; ?></td>
<td><?php echo $fila['nop']; ?></td>
<td><?php echo $fila['doc']; ?></td>
<td><?php echo $fila['niv']; ?></td>
<td><?php echo $fila['dir']; ?></td>
<td><?php echo $fila['tel']; ?></td>
<td><?php echo $fila['nh']; ?></td>
<td><?php echo $fila['docen']; ?></td>
<td><?php echo $fila['val']; ?></td>
<td><?php echo $fila['ncon']; ?></td>
<td><?php echo $fila['vig']; ?></td>
<td><?php echo $fila['se']; ?></td>
<td><?php echo $fila['estado']; ?></td>
<td><?php echo $fila['pro']; ?></td>





<?php
}

}

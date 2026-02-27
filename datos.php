<?php 
$conexion=mysqli_connect('localhost','root','','login');
$continente=$_POST['continente'];

	$sql="SELECT ncurso,
			 id_curso,
			 ncurso 
		from t_mundo 
		where id_curso='$continente'";

	$result=mysqli_query($conexion,$sql);

	$cadena="<label>NOMBRE DEL CURSO</label> 

	<div class='row'>
	<div align='right' class='col-lg-12'>
                <div class='form-group'>
	<select  class='form-control' id='ncu' >
	
	</div> 
                </div>  
				</div>
	";

	while ($ver=mysqli_fetch_row($result)) {
		$cadena=$cadena.'<option value='.$ver[0].'>'.utf8_encode($ver[2]).'</option>';
	}

	echo  $cadena."</select>";
	

?>
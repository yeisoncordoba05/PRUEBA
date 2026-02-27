<?php


$conn = mysqli_connect("localhost","root","","login");
if(!$conn){
    die("Cannot connect to the database. Error: ".mysqli_error($conn));
}

?>
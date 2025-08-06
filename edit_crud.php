<?php

include("conexion.php");

$con = connection();

$id = $_POST['id'];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];

$sql = "UPDATE persona SET id= '$id', nombre= '$name', apellido= '$lastname', usuario= '$username', clave= '$npassword', email= '$email'";
$query = mysqli($con, $sql);

if($query){
    header("Location: index.php");
}


?>
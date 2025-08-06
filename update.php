<?php

include("conexion.php");

$con = connection();

$id = $_GET['id'];

$sql = "SELECT * FROM persona WHERE id ='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD con Bootstrap</title>
    <!-- Bootstrap CSS 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Editar Usuario</h2>
    
    <div class="card shadow p-4 mb-5">
        <form action="edit_crud.php" method="post">


            <div class="row mb-3">
                <div class="col-md-2">
                    <input type="text" name="id" class="form-control" placeholder="ID" value="<?= $row['id'] ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="name" class="form-control" placeholder="Nombre" value="<?= $row['nombre'] ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="lastname" class="form-control" placeholder="Apellido" value="<?= $row['apellido'] ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="username" class="form-control" placeholder="Usuario" value="<?= $row['usuario'] ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="password" class="form-control" placeholder="Contraseña" value="<?= $row['clave'] ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="email" class="form-control" placeholder="Correo" value="<?= $row['email'] ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Actualizar</button>
        </form>
    </div>

    
</body>
</html>
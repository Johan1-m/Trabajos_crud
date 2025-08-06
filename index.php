<?php
include("conexion.php");
$con = connection();

$sql = "SELECT * FROM persona";
$query = mysqli_query($con, $sql);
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
    <h2 class="text-center mb-4">Formulario de Registro</h2>
    
    <div class="card shadow p-4 mb-5">
        <form action="insertar_crud.php" method="post">
            <div class="row mb-3">
                <div class="col-md-2">
                    <input type="text" name="id" class="form-control" placeholder="ID">
                </div>
                <div class="col-md-2">
                    <input type="text" name="name" class="form-control" placeholder="Nombre">
                </div>
                <div class="col-md-2">
                    <input type="text" name="lastname" class="form-control" placeholder="Apellido">
                </div>
                <div class="col-md-2">
                    <input type="text" name="username" class="form-control" placeholder="Usuario">
                </div>
                <div class="col-md-2">
                    <input type="text" name="password" class="form-control" placeholder="Contraseña">
                </div>
                <div class="col-md-2">
                    <input type="text" name="email" class="form-control" placeholder="Correo">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Agregar Usuario</button>
        </form>
    </div>

    <h2 class="text-center mb-3">Usuarios Registrados</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Usuario</th>
                    <th>Contraseña</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php while ($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['apellido'] ?></td>
                        <td><?= $row['usuario'] ?></td>
                        <td><?= $row['clave'] ?></td>
                        <td><?= $row['email'] ?></td>


                        <td><a href="update.php? id=<?= $row['id'] ?>"  class="btn btn-sm btn-warning">Editar</a></td>

                        <td><a href="delete.php"   class="btn btn-sm btn-danger">Eliminar</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS (opcional para componentes dinámicos) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

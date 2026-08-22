<?php
session_start();

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Panel Administrador</title>
        <link rel="stylesheet" href="css/panel.css">
    </head>
    <body>
        <div class="container">
            <h2>Panel Administrador</h2>
            <p>Bienvenido: <strong><?php echo $_SESSION["usuario"]; ?></strong></p>
                <ul class="menu">
                    <li><a href="agregar_personal.php">Agregar Personal</a></li>
                    <li><a href="agregar_grupo.php">Agregar Grupo</a></li>
                    <li><a href="agregar_alumno.php">Agregar Alumno</a></li>
                    <li><a href="agrega_usuario.php">Agregar Usuario</a></li>
                    <li><a href="logout.php">Cerrar Sesion</a></li><!--PENDIENTE-->
                </ul>   
        </div>
    </body>
</html>
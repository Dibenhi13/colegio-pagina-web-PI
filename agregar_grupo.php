<?php
session_start();
include("conexion.php");

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}

$mensaje = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $grupo = $_POST["grupo"];
    $id_usu = $_SESSION["id_usu"];

    $stmt = $conn->prepare("
        INSERT INTO grupo (id_usu, grupo_gpo)
        VALUES (?, ?)
    ");

    $stmt->bind_param("is", $id_usu, $grupo);

    if($stmt->execute()){
        $mensaje = "<p class='success'>Grupo agregado correctamente.</p>";
    } else {
        $mensaje = "<p class='error'>Error al agregar grupo.</p>";
    }

    $stmt->close();
}

$grupos = $conn->query("
    SELECT grupo.*, usuarios.usuario_usu
    FROM grupo
    LEFT JOIN usuarios ON grupo.id_usu = usuarios.id_usu
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Agregar Grupo</title>
        <link rel="stylesheet" href="css/grupo.css">
</head>

<body>

<div class="container">

    <h2>Agregar Grupo</h2>

    <form method="POST">

        <input
            type="text"
            name="grupo"
            placeholder="Nombre del Grupo"
            required
        >

        <input
            type="submit"
            value="Guardar"
        >

    </form>

    <?php echo $mensaje; ?>

    <hr>

    <h3>Grupos Registrados</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Grupo</th>
                <th>Usuario</th>
            </tr>
        </thead>

        <tbody>

        <?php while($row = $grupos->fetch_assoc()): ?>

            <tr>
                <td><?php echo $row["id_gpo"]; ?></td>
                <td><?php echo $row["grupo_gpo"]; ?></td>
                <td><?php echo $row["usuario_usu"]; ?></td>
            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <br>

    <a href="panel.php">Volver al Panel</a>

</div>

</body>
</html>
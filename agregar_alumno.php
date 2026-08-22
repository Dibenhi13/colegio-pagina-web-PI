<?php
session_start();
include("conexion.php");

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}

$mensaje = "";

$grupos = $conn->query("SELECT * FROM grupo");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $id_gpo = $_POST["id_gpo"];

    $stmt = $conn->prepare("
        INSERT INTO alumnos (id_gpo, nombre_alu, apellidos_alu)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("iss", $id_gpo, $nombre, $apellido);

    if($stmt->execute()){
        $mensaje = "<p class='success'>Alumno agregado correctamente.</p>";
    } else {
        $mensaje = "<p class='error'>Error al agregar alumno.</p>";
    }

    $stmt->close();
}

$alumnos = $conn->query("
    SELECT alumnos.*, grupo.grupo_gpo
    FROM alumnos
    LEFT JOIN grupo ON alumnos.id_gpo = grupo.id_gpo
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Agregar Alumno</title>
        <link rel="stylesheet" href="css/alumnos.css">
</head>

<body>

<div class="container">

    <h2>Agregar Alumno</h2>

    <form method="POST">

        <input
            type="text"
            name="nombre"
            placeholder="Nombre"
            required
        >

        <input
            type="text"
            name="apellido"
            placeholder="Apellidos"
            required
        >

        <select name="id_gpo" required>

            <option value="">Seleccionar Grupo</option>

            <?php while($row = $grupos->fetch_assoc()): ?>

                <option value="<?php echo $row["id_gpo"]; ?>">
                    <?php echo $row["grupo_gpo"]; ?>
                </option>

            <?php endwhile; ?>

        </select>

        <input type="submit" value="Guardar">

    </form>

    <?php echo $mensaje; ?>

    <hr>

    <h3>Alumnos Registrados</h3>

    <table>

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Grupo</th>
            </tr>
        </thead>

        <tbody>

        <?php while($row = $alumnos->fetch_assoc()): ?>

            <tr>
                <td><?php echo $row["nombre_alu"]; ?></td>
                <td><?php echo $row["apellidos_alu"]; ?></td>
                <td><?php echo $row["grupo_gpo"]; ?></td>
            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <br>

    <a href="panel.php">Volver al Panel</a>

</div>

</body>
</html>
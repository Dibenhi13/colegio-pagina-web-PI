<?php
session_start();
include("conexion.php");

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}

$mensaje = "";

$usuarios = $conn->query("
    SELECT id_usu, usuario_usu, rol
    FROM usuarios
");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id_usu = $_POST["id_usu"];
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];

    $stmt = $conn->prepare("
        INSERT INTO personal (id_usu, maestra, correo, cel)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isss",
        $id_usu,
        $nombre,
        $correo,
        $telefono
    );

    if($stmt->execute()){
        $mensaje = "<p class='success'>Personal agregado correctamente.</p>";
    } else {
        $mensaje = "<p class='error'>Error al agregar personal.</p>";
    }

    $stmt->close();
}

$personal = $conn->query("
    SELECT personal.*, usuarios.usuario_usu, usuarios.rol
    FROM personal
    INNER JOIN usuarios
    ON personal.id_usu = usuarios.id_usu
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Agregar Personal</title>
        <link rel="stylesheet" href="css/personal.css">
</head>

<body>

<div class="container">

    <h2>Agregar Personal</h2>

    <form method="POST">

        <input
            type="text"
            name="nombre"
            placeholder="Nombre completo"
            required
        >

        <input
            type="email"
            name="correo"
            placeholder="Correo"
            required
        >

        <input
            type="text"
            name="telefono"
            placeholder="Teléfono"
            required
        >

        <select name="id_usu" required>

            <option value="">Seleccionar Usuario</option>

            <?php while($row = $usuarios->fetch_assoc()): ?>

                <option value="<?php echo $row["id_usu"]; ?>">

                    <?php
                    echo $row["usuario_usu"] . " - " . $row["rol"];
                    ?>

                </option>

            <?php endwhile; ?>

        </select>

        <input
            type="submit"
            value="Agregar Personal"
        >

    </form>

    <?php echo $mensaje; ?>

    <hr>

    <h3>Personal Registrado</h3>

    <table>

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Usuario</th>
                <th>Rol</th>
            </tr>
        </thead>

        <tbody>

        <?php while($row = $personal->fetch_assoc()): ?>

            <tr>

                <td>
                    <?php echo $row["maestra"]; ?>
                </td>

                <td>
                    <?php echo $row["correo"]; ?>
                </td>

                <td>
                    <?php echo $row["cel"]; ?>
                </td>

                <td>
                    <?php echo $row["usuario_usu"]; ?>
                </td>

                <td>
                    <?php echo $row["rol"]; ?>
                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <br>

    <a href="panel.php">Volver al Panel</a>

</div>

</body>
</html>
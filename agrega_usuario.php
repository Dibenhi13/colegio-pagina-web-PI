<?php
session_start();
include("conexion.php");

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}

$mensaje = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $usuario = trim($_POST["usuario_usu"]);
    $password = trim($_POST["password_usu"]);
    $rol = $_POST["rol"];

    if($usuario == "" || $password == "" || $rol == ""){
        $mensaje = "<p class='error'>Todos los campos son obligatorios.</p>";
    }
    else{

        // Revisar si el nombre de usuario ya existe
        $stmt = $conn->prepare(
            "SELECT id_usu FROM usuarios WHERE usuario_usu = ?"
        );

        $stmt->bind_param("s", $usuario);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if($resultado->num_rows > 0){

            $mensaje = "<p class='error'>El nombre de usuario ya existe.</p>";

        }
        else{

            // Agregar nuevo usuario
            $stmt = $conn->prepare(
                "INSERT INTO usuarios (usuario_usu, password_usu, rol)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $usuario,
                $password,
                $rol
            );

            if($stmt->execute()){

                $mensaje = "<p class='success'>Usuario agregado correctamente.</p>";

            }
            else{

                $mensaje = "<p class='error'>Error al agregar usuario.</p>";

            }
        }
    }
}


// Obtener usuarios registrados
$usuarios = $conn->query(
    "SELECT id_usu, usuario_usu, rol
     FROM usuarios
     ORDER BY id_usu ASC"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Agregar Usuario</title>

    <link rel="stylesheet" href="css/usuarios.css">

</head>

<body>

<div class="container">

    <div class="encabezado">

        <div>
            <span class="seccion">ADMINISTRACIÓN / USUARIOS</span>

            <h2>Administración de Usuarios</h2>

            <p>
                Registra las cuentas que tendrán acceso al sistema escolar.
            </p>
        </div>

        <a href="panel.php" class="btn-regresar">
            Volver al panel
        </a>

    </div>


    <?php echo $mensaje; ?>


    <div class="formulario-container">

        <h3>Agregar nuevo usuario</h3>

        <form method="POST">

            <div class="campo">

                <label for="usuario_usu">
                    Nombre de usuario
                </label>

                <input
                    type="text"
                    id="usuario_usu"
                    name="usuario_usu"
                    placeholder="Ej. jperez"
                    required
                >

            </div>


            <div class="campo">

                <label for="password_usu">
                    Contraseña
                </label>

                <input
                    type="password"
                    id="password_usu"
                    name="password_usu"
                    placeholder="Ingresa una contraseña"
                    required
                >

            </div>


            <div class="campo">

                <label for="rol">
                    Rol
                </label>

                <select
                    id="rol"
                    name="rol"
                    required
                >

                    <option value="">
                        Selecciona un rol
                    </option>

                    <option value="director">
                        Director
                    </option>

                    <option value="maestro">
                        Maestro
                    </option>

                </select>

            </div>


            <div class="campo boton-campo">

                <input
                    type="submit"
                    value="Agregar Usuario"
                >

            </div>

        </form>

    </div>


    <div class="tabla-container">

        <div class="tabla-titulo">

            <div>

                <h3>Usuarios registrados</h3>

                <p>
                    Cuentas actualmente registradas en el sistema.
                </p>

            </div>

        </div>


        <div class="tabla-scroll">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                    </tr>

                </thead>

                <tbody>

                <?php if($usuarios->num_rows > 0){ ?>

                    <?php while($row = $usuarios->fetch_assoc()){ ?>

                        <tr>

                            <td>
                                <?php echo $row["id_usu"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["usuario_usu"]); ?>
                            </td>

                            <td>

                                <span class="rol">

                                    <?php echo ucfirst(htmlspecialchars($row["rol"])); ?>

                                </span>

                            </td>

                        </tr>

                    <?php } ?>

                <?php }
                else { ?>

                    <tr>

                        <td colspan="3" class="sin-registros">
                            No hay usuarios registrados.
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>
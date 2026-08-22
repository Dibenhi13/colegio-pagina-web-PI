<?php
    session_start();
    include("conexion.php");

    $mensaje = "";

    //EN PHP, isset() es una estructura del lenguaje que comprueba si una variable esta declarada (existe) y su valor es diferente de null
    if(isset($_SESSION["rol"]) && $_SESSION["rol"] == "director"){
        header("Location: panel.php");
        exit;
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $usuario = $_POST["usuario"];
        $password = $_POST["password"];

        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario_usu = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt -> get_result();


        if($resultado->num_rows > 0){    
            $row = $resultado->fetch_assoc(); //LECTURA

            if($password == $row["password_usu"] && $row["rol"] == "director"){
                $_SESSION["id_usu"] = $row["id_usu"];
                $_SESSION["usuario"] = $row["usuario_usu"];
                $_SESSION["rol"] = $row["rol"];

                header("Location: panel.php");
                exit();
            }
            else{
                $mensaje = "<p class='error'>Credenciales incorrectas</p>";
            }
        }
        else{
            $mensaje = "<p class='error'>Usuario No Encontrado</p>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Administrador</title>
        <link rel="stylesheet" href="css/login.css">
    </head>
    <body>
        <div class="container">
            <h2>Login Administrador</h2>
            <form method="POST">
                <input type = "text" name="usuario" placeholder="Usuario" required>
                <input type = "password" name="password" placeholder="Contrasena" required>
                <input type = "submit" value = "Ingresar">
            </form>
            <?php echo $mensaje; ?>
        </div>


    </body>
</html>
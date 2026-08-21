<?php
include 'conexion.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!isset($_POST['usuario_usu'], $_POST['password_usu'], $_POST['rol'])){
        die("Error: Faltan datos en el formulario.");
    }

    $user = trim($_POST['usuario_usu']);
    $pass = $_POST['password_usu'];
    $rol = trim($_POST['rol']);

    if($user === '' || $pass === '' || $rol === ''){
        die("Error: Ningun campo puede estar vacio");
    }

    //Se crea el hash de la contrasena
    $pass_encriptada = password_hash($pass, PASSWORD_DEFAULT);

    //Verificar si el usuario ya existe
    $checkUser = $conn->prepare("SELECT id_usu FROM usuarios WHERE usuario_usu = ?");
    $checkUser->execute([$user]);
    $checkUser->store_result(); // NECESARIO PARA PODER USAR NUM_ROWS

    if($checkUser->num_rows > 0){
        echo "Error: El nombre de usuario '" . htmlspecialchars($user) . "' no esta disponible.<br>";
        echo "<a href='form_usuarios.php'>Intentar de nuevo</a>";
    }
    else{
        //Se guarda como hash, no la contrasena real
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario_usu, password_usu, rol) VALUES (?, ?, ?)");
        if($stmt->execute([$user, $pass_encriptada, $rol])){
            echo "Cuenta creada con exito.<br>";
            echo"<a href='panel.php'>Inicio</a>";
        }
        else{
            echo "Error al procesa la solicitud: " . $stmt->error;
        }
    }
}
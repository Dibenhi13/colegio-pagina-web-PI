<?php
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $base_datos = "colegio";
    $puerto = 3306;

    $conn = new mysqli($servidor, $usuario, $password, $base_datos, $puerto);

    if($conn -> connect_error){
        die("Error de conexion: " . $conn->connect_error);
    }

    $conn->set_charset("utf8");
?>
<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario_id = $_POST['usuario_id'];
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $usuario = trim($_POST['usuario']);

    $sql = "UPDATE usuarios
            SET nombre=?,
                apellido=?,
                correo=?,
                telefono=?,
                usuario=?
            WHERE usuario_id=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssi",
        $nombre,
        $apellido,
        $correo,
        $telefono,
        $usuario,
        $usuario_id
    );

    if($stmt->execute()){
        header("Location: ../clientes/cliente_perfil.php?actualizado=1");
    }else{
        header("Location: ../clientes/cliente_perfil.php?error=1");
    }

    exit();
}
?>
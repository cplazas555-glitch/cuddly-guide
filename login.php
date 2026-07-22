<?php
session_start();

include "php/conexion.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios
            WHERE (usuario=? OR correo=?)
            AND estado='Activo'";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Error: " . $conn->error);
    }

    $stmt->bind_param("ss",$usuario,$usuario);

    $stmt->execute();

    $resultado = $stmt->get_result();

   if($resultado->num_rows > 0){

    $fila = $resultado->fetch_assoc();

    if(password_verify($password, $fila["password"])){
$_SESSION["id"] = $fila["usuario_id"];
$_SESSION["usuario"] = $fila["usuario"];
$_SESSION["nombre"] = $fila["nombre"];
$_SESSION["apellido"] = $fila["apellido"];
$_SESSION["rol"] = $fila["rol"];

switch($fila["rol"]){

    case "Administrador":

        header("Location: admin/dashboard.php");
        break;

    case "Empleado":

        header("Location: empleado/dashboard.php");
        break;

    case "Cliente":

        header("Location: clientes/dashboard.php");
        break;

    default:

        session_destroy();

        echo "<script>

            alert('Rol no válido');

            window.location='login.php';

        </script>";

        exit();

}

exit();


    

    }else{

        echo "<script>alert('Contraseña incorrecta');</script>";

    }

}else{

    echo "<script>alert('Usuario no encontrado');</script>";

}

}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar Sesión | FERROMINER'S</title>

    <link rel="stylesheet" href="css/login.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

<div class="contenedor-login">

    <!-- LADO IZQUIERDO -->

    <div class="lado-imagen">

    <div class="slider-login">

        <div class="slide-login activo">

            <img src="img/login1.png" alt="Herramientas">

            <div class="contenido-slide">

                <img src="img/logo2.jpeg" class="logo-login">

                <h1>FERROMINER'S</h1>

                <h2>Herramientas para cada proyecto</h2>

                <p>
                    Calidad, seguridad y confianza para profesionales y hogares.
                </p>

            </div>

        </div>

        <div class="slide-login">

            <img src="img/login2.png" alt="Materiales">

            <div class="contenido-slide">

                <img src="img/logo2.jpeg" class="logo-login">

                <h1>FERROMINER'S</h1>

                <h2>Todo para construir</h2>

                <p>
                    Materiales de excelente calidad al mejor precio.
                </p>

            </div>

        </div>

        <div class="slide-login">

            <img src="img/login3.png" alt="Electricidad">

            <div class="contenido-slide">

                <img src="img/logo2.jpeg" class="logo-login">

                <h1>FERROMINER'S</h1>

                <h2>Soluciones para tu hogar</h2>

                <p>
                    Encuentra todo para remodelar y mejorar tus espacios.
                </p>

            </div>

        </div>

    </div>

</div>
    <!-- LADO DERECHO -->

    <div class="lado-formulario">

        <form action="login.php" method="POST">

            <h2>Iniciar Sesión</h2>

            <p>

                Ingresa tus credenciales para acceder al sistema.

            </p>

            <div class="input-box">

                <i class="fa-solid fa-user"></i>

                <input
                type="text"
                name="usuario"
                placeholder="Usuario"
                required>

            </div>

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input
                type="password"
                id="password"
                name="password"
                placeholder="Contraseña"
                required>

                <i
                class="fa-solid fa-eye ver-password"
                id="mostrarPassword">
                </i>

            </div>

            <div class="opciones">

                <label>

                    <input type="checkbox">

                    Recordarme

                </label>

                <a href="#">

                    ¿Olvidaste tu contraseña?

                </a>

            </div>

            <button type="submit">

                Ingresar

            </button>

            <div class="registro">

                ¿No tienes una cuenta?

                <a href="registro.php">

                    Regístrate

                </a>

            </div>

        </form>

    </div>

</div>

<script src="js/login.js"></script>

</body>

</html>
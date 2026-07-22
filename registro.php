<?php
session_start();

include "php/conexion.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre    = trim($_POST["nombre"]);
    $apellido  = trim($_POST["apellido"]);
    $documento = trim($_POST["documento"]);
    $telefono  = trim($_POST["telefono"]);
    $direccion = trim($_POST["direccion"]);
    $correo    = trim($_POST["correo"]);
    $usuario   = trim($_POST["usuario"]);
    $password  = $_POST["password"];
    $confirmar = $_POST["confirmar_password"];

    $rol    = "Cliente";
    $estado = "Activo";

    /*=====================================
            VALIDAR CONTRASEÑAS
    ======================================*/

    if($password != $confirmar){

        echo "<script>
                alert('Las contraseñas no coinciden.');
              </script>";

    }else{

        /*=====================================
                VALIDAR USUARIO/CORREO
        ======================================*/

        $consulta = $conn->prepare("
            SELECT usuario_id
            FROM usuarios
            WHERE correo=? OR usuario=?
        ");

        $consulta->bind_param("ss",$correo,$usuario);

        $consulta->execute();

        $consulta->store_result();

        if($consulta->num_rows > 0){

            echo "<script>
                    alert('El usuario o el correo ya existen.');
                  </script>";

        }else{

            /*=====================================
                    ENCRIPTAR CONTRASEÑA
            ======================================*/

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            /*=====================================
                    INSERTAR EN USUARIOS
            ======================================*/

            $sql = "INSERT INTO usuarios(

                        nombre,
                        apellido,
                        correo,
                        telefono,
                        usuario,
                        password,
                        rol,
                        estado

                    )

                    VALUES(

                        ?,?,?,?,?,?,?,?

                    )";

            $stmt = $conn->prepare($sql);

            if(!$stmt){

                die("Error: ".$conn->error);

            }

            $stmt->bind_param(

                "ssssssss",

                $nombre,
                $apellido,
                $correo,
                $telefono,
                $usuario,
                $passwordHash,
                $rol,
                $estado

            );
                        if($stmt->execute()){

                /*=====================================
                        OBTENER EL ID DEL USUARIO
                ======================================*/

                $usuario_id = $conn->insert_id;

                /*=====================================
                        INSERTAR EN CLIENTES
                ======================================*/

                $sqlCliente = $conn->prepare("

                    INSERT INTO clientes(

                        usuario_id,
                        nombre,
                        apellido,
                        cedula,
                        telefono,
                        correo,
                        direccion,
                        estado

                    )

                    VALUES(

                        ?,?,?,?,?,?,?,?

                    )

                ");

                if(!$sqlCliente){

                    die("Error: ".$conn->error);

                }

                $sqlCliente->bind_param(

                    "isssssss",

                    $usuario_id,
                    $nombre,
                    $apellido,
                    $documento,
                    $telefono,
                    $correo,
                    $direccion,
                    $estado

                );

                if($sqlCliente->execute()){

                    echo "<script>

                        alert('Cuenta creada correctamente.');

                        window.location='login.php';

                    </script>";

                }else{

                    echo "<script>

                        alert('Error al registrar el cliente.');

                    </script>";

                }

            }else{

                echo "<script>

                    alert('Error al registrar el usuario.');

                </script>";

            }

        }

    }

}
?>
<!DOCTYPE html>
<html lang="es">
    <head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registro | FERROMINER'S</title>

    <link rel="stylesheet" href="css/registro.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>

<div class="contenedor-registro">

    <!--==============================
            PANEL IZQUIERDO
    ===============================-->

    <div class="lado-imagen">

        <div class="slider-registro">

            <div class="slide-registro activo">

                <img src="img/login1.png" alt="">

                <div class="contenido-slide">

                    <img src="img/logo2.jpeg"
                         class="logo-registro">

                    <h1>FERROMINER'S</h1>

                    <h2>Únete a nuestra comunidad</h2>

                    <p>

                        Regístrate para comprar productos,
                        consultar pedidos y disfrutar de
                        promociones exclusivas.

                    </p>

                </div>

            </div>

            <div class="slide-registro">

                <img src="img/login2.png" alt="">

                <div class="contenido-slide">

                    <img src="img/logo2.jpeg"
                         class="logo-registro">

                    <h1>FERROMINER'S</h1>

                    <h2>Todo para construir</h2>

                    <p>

                        Herramientas, materiales y
                        soluciones para cada proyecto.

                    </p>

                </div>

            </div>

        </div>

    </div>

    <!--==============================
            FORMULARIO
    ===============================-->

    <div class="lado-formulario">

        <form action="" method="POST">

            <h2>Crear Cuenta</h2>

            <p>

                Completa la información para registrarte.

            </p>

            <div class="fila">

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="nombre"
                        placeholder="Nombre"
                        required>

                </div>

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="apellido"
                        placeholder="Apellido"
                        required>

                </div>

            </div>

            <div class="fila">

                <div class="input-box">

                    <i class="fa-solid fa-id-card"></i>

                    <input
                        type="text"
                        name="documento"
                        placeholder="Cédula"
                        required>

                </div>

                <div class="input-box">

                    <i class="fa-solid fa-phone"></i>

                    <input
                        type="text"
                        name="telefono"
                        placeholder="Teléfono"
                        required>

                </div>

            </div>

            <div class="fila">

                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="correo"
                        placeholder="Correo electrónico"
                        required>

                </div>

                <div class="input-box">

                    <i class="fa-solid fa-location-dot"></i>

                    <input
                        type="text"
                        name="direccion"
                        placeholder="Dirección"
                        required>

                </div>

            </div>
                        <div class="fila">

                <div class="input-box">

                    <i class="fa-solid fa-user-tag"></i>

                    <input
                        type="text"
                        name="usuario"
                        placeholder="Nombre de usuario"
                        required>

                </div>

            </div>

            <div class="fila">

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Contraseña"
                        required>

                    <i class="fa-solid fa-eye ver-password"
                       id="mostrarPassword">
                    </i>

                </div>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="confirmarPassword"
                        name="confirmar_password"
                        placeholder="Confirmar contraseña"
                        required>

                    <i class="fa-solid fa-eye ver-password"
                       id="mostrarConfirmar">
                    </i>

                </div>

            </div>

            <button type="submit">

                <i class="fa-solid fa-user-plus"></i>

                Crear Cuenta

            </button>

            <div class="registro">

                ¿Ya tienes una cuenta?

                <a href="login.php">

                    Inicia sesión

                </a>

            </div>

        </form>

    </div>

</div>

<script>

const mostrarPassword = document.getElementById("mostrarPassword");
const password = document.getElementById("password");

mostrarPassword.addEventListener("click",function(){

    if(password.type==="password"){

        password.type="text";

        this.classList.replace("fa-eye","fa-eye-slash");

    }else{

        password.type="password";

        this.classList.replace("fa-eye-slash","fa-eye");

    }

});

const mostrarConfirmar=document.getElementById("mostrarConfirmar");
const confirmar=document.getElementById("confirmarPassword");

mostrarConfirmar.addEventListener("click",function(){

    if(confirmar.type==="password"){

        confirmar.type="text";

        this.classList.replace("fa-eye","fa-eye-slash");

    }else{

        confirmar.type="password";

        this.classList.replace("fa-eye-slash","fa-eye");

    }

});

</script>

</body>

</html>
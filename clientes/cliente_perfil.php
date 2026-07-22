<?php
session_start();
require_once "../php/conexion.php";

// Verificar sesión
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$usuario_id = $_SESSION['id'];

// Consulta de datos del usuario
$sql = "SELECT
            usuario_id,
            nombre,
            apellido,
            correo,
            telefono,
            usuario,
            rol,
            estado,
            fecha_registro
        FROM usuarios
        WHERE usuario_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conn->error);
}

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    die("Usuario no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mi Perfil | Ferrominer's</title>

    <link rel="stylesheet" href="css_cliente/encabezado.css">
    <link rel="stylesheet" href="css_cliente/dashboard.css">
    <link rel="stylesheet" href="css_cliente/pie.css">
    <link rel="stylesheet" href="css_cliente/perfil.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

    <?php include "includes/encabezado.php"; ?>

    <main class="perfil-cliente">

        <div class="perfil-card">

            <div class="perfil-header">

                <div>
                    <span>Mi Cuenta</span>
                    <h2>Mi Perfil</h2>
                </div>

                <div>
                    <strong><?php echo htmlspecialchars($usuario['usuario']); ?></strong>
                </div>

            </div>

            <div class="perfil-info">

                <div class="dato">
                    <strong>ID Usuario</strong>
                    <span><?php echo $usuario['usuario_id']; ?></span>
                </div>

                <div class="dato">
                    <strong>Nombre Completo</strong>
                    <span>
                        <?php
                        echo htmlspecialchars(
                            $usuario['nombre'] . ' ' . $usuario['apellido']
                        );
                        ?>
                    </span>
                </div>

                <div class="dato">
                    <strong>Correo Electrónico</strong>
                    <span><?php echo htmlspecialchars($usuario['correo']); ?></span>
                </div>

                <div class="dato">
                    <strong>Teléfono</strong>
                    <span><?php echo htmlspecialchars($usuario['telefono']); ?></span>
                </div>

                <div class="dato">
                    <strong>Nombre de Usuario</strong>
                    <span><?php echo htmlspecialchars($usuario['usuario']); ?></span>
                </div>

                <div class="dato">
                    <strong>Rol</strong>
                    <span><?php echo ucfirst($usuario['rol']); ?></span>
                </div>

                <div class="dato">
                    <strong>Estado</strong>
                    <span><?php echo ucfirst($usuario['estado']); ?></span>
                </div>

                <div class="dato">
                    <strong>Fecha de Registro</strong>
                    <span>
                        <?php echo date("d/m/Y", strtotime($usuario['fecha_registro'])); ?>
                    </span>
                </div>

            </div>

            <div class="acciones-perfil">

                <button class="btn-perfil" onclick="abrirModal()">
                    <i class="fas fa-user-edit"></i>
                    Editar Información
                </button>

                <a href="../php/logout.php"
                    class="btn-perfil btn-danger"
                    onclick="return confirm('¿Deseas cerrar sesión?')">

                    <i class="fas fa-sign-out-alt"></i>
                    Cerrar Sesión
                </a>

            </div>
        </div>
    </main>

    <div id="modalPerfil" class="modal">

        <div class="modal-contenido">

            <div class="modal-header">
                <h3>Editar Información</h3>

                <span class="cerrar-modal" onclick="cerrarModal()">
                    &times;
                </span>
            </div>

            <form action="../php/actualizar_perfil.php" method="POST">

                <input type="hidden"
                    name="usuario_id"
                    value="<?php echo $usuario['usuario_id']; ?>">

                <div class="grupo-formulario">
                    <label>Nombre</label>
                    <input type="text"
                        name="nombre"
                        value="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                        required>
                </div>

                <div class="grupo-formulario">
                    <label>Apellido</label>
                    <input type="text"
                        name="apellido"
                        value="<?php echo htmlspecialchars($usuario['apellido']); ?>"
                        required>
                </div>

                <div class="grupo-formulario">
                    <label>Correo</label>
                    <input type="email"
                        name="correo"
                        value="<?php echo htmlspecialchars($usuario['correo']); ?>"
                        required>
                </div>

                <div class="grupo-formulario">
                    <label>Teléfono</label>
                    <input type="text"
                        name="telefono"
                        value="<?php echo htmlspecialchars($usuario['telefono']); ?>">
                </div>

                <div class="grupo-formulario">
                    <label>Usuario</label>
                    <input type="text"
                        name="usuario"
                        value="<?php echo htmlspecialchars($usuario['usuario']); ?>"
                        required>
                </div>

                <button type="submit" class="btn-guardar">
                    Guardar Cambios
                </button>

            </form>

        </div>

    </div>

    <?php include "includes/pie.php"; ?>

    <script>
        function abrirModal() {
            document.getElementById("modalPerfil").style.display = "flex";
        }

        function cerrarModal() {
            document.getElementById("modalPerfil").style.display = "none";
        }

        window.onclick = function(event) {

            const modal = document.getElementById("modalPerfil");

            if (event.target === modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>

</html>
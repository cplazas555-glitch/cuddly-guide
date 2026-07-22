<?php

if (session_status() == PHP_SESSION_NONE) {

    session_start();
}

/*=====================================
        VALIDAR SESIÓN
======================================*/

if (!isset($_SESSION["id"])) {

    header("Location: ../login.php");
    exit();
}

if ($_SESSION["rol"] != "Cliente") {

    header("Location: ../login.php");
    exit();
}

/*=====================================
        CONEXIÓN
======================================*/

require_once "../php/conexion.php";

/*=====================================
        OBTENER CLIENTE
======================================*/

$idUsuario = $_SESSION["id"];

$sql = "SELECT

            c.*,
            u.usuario

        FROM clientes c

        INNER JOIN usuarios u

        ON c.usuario_id = u.usuario_id

        WHERE u.usuario_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $idUsuario);

$stmt->execute();

$cliente = $stmt->get_result()->fetch_assoc();

?>

<header class="encabezado">

    <!--=====================================
                BARRA SUPERIOR
    ======================================-->

    <div class="barra-superior">

        <div class="contenedor-header">

            <!-- LOGO -->

            <a href="dashboard.php" class="logo">

                <img src="../img/logo2.jpeg" alt="FERROMINER'S">

                <div>

                    <h2>FERROMINER'S</h2>

                    <span>Ferretería Online</span>

                </div>

            </a>

            <!-- BUSCADOR -->

            <form class="buscador">

                <input
                    type="text"
                    placeholder="¿Qué estás buscando?">

                <button type="submit">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </button>

            </form>

            <!-- ICONOS -->

            <div class="acciones-header">

                <a href="favoritos.php">

                    <i class="fa-regular fa-heart"></i>

                </a>

                <a href="carrito.php">

                    <i class="fa-solid fa-cart-shopping"></i>

                    <span class="contador">

                        0

                    </span>

                </a>

                <a href="notificaciones.php">

                    <i class="fa-regular fa-bell"></i>

                </a>
                <!-- PERFIL -->

                <div class="perfil-cliente">

                    <button
                        type="button"
                        class="btn-perfil">

                        <div class="avatar">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div class="datos-usuario">

                            <small>

                                Bienvenido

                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $cliente["nombre"] . " " . $cliente["apellido"]
                                );
                                ?>

                            </strong>

                        </div>

                        <i class="fa-solid fa-chevron-down flecha"></i>

                    </button>

                    <!--=========================
                            MENÚ PERFIL
                    =========================-->

                    <div class="menu-perfil">

                        <div class="cabecera-perfil">

                            <div class="avatar-grande">

                                <i class="fa-solid fa-user"></i>

                            </div>

                            <h3>

                                <?php
                                echo htmlspecialchars(
                                    $cliente["nombre"] . " " . $cliente["apellido"]
                                );
                                ?>

                            </h3>

                            <p>

                                <?php
                                echo htmlspecialchars($cliente["correo"]);
                                ?>

                            </p>

                        </div>

                        <a href="cliente_perfil.php">

                            <i class="fa-solid fa-user"></i>

                            Mi Perfil

                        </a>

                        <a href="pedidos.php">

                            <i class="fa-solid fa-box"></i>

                            Mis Pedidos

                        </a>

                        <a href="favoritos.php">

                            <i class="fa-solid fa-heart"></i>

                            Favoritos

                        </a>

                        <a href="carrito.php">

                            <i class="fa-solid fa-cart-shopping"></i>

                            Mi Carrito

                        </a>

                        <hr>

                        <a href="../php/logout.php"
                            class="btn-perfil btn-danger"
                            onclick="return confirm('¿Deseas cerrar sesión?')">

                            <i class="fa-solid fa-right-from-bracket"></i>
                            Cerrar sesión

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!--=====================================
                MENÚ PRINCIPAL
    ======================================-->

    <nav class="menu-principal">

        <div class="contenedor-header">

            <a href="dashboard.php">

                <i class="fa-solid fa-house"></i>

                Inicio

            </a>

            <a href="productos.php">

                <i class="fa-solid fa-store"></i>

                Productos

            </a>

            <a href="promociones.php">

                <i class="fa-solid fa-tags"></i>

                Promociones

            </a>

            <a href="pedidos.php">

                <i class="fa-solid fa-box"></i>

                Mis Pedidos

            </a>

            <a href="cliente_perfil.php">

                <i class="fa-solid fa-id-card"></i>

                Mi Perfil

            </a>

            <button
                class="btn-menu-movil">

                <i class="fa-solid fa-bars"></i>

            </button>
            <button
                class="btn-menu-movil"
                type="button">

                <i class="fa-solid fa-bars"></i>

            </button>

        </div>

    </nav>

    <!--=====================================
            MENÚ RESPONSIVE
    ======================================-->

    <div class="menu-responsive">

        <a href="dashboard.php">

            <i class="fa-solid fa-house"></i>

            Inicio

        </a>

        <a href="productos.php">

            <i class="fa-solid fa-store"></i>

            Productos

        </a>

        <a href="promociones.php">

            <i class="fa-solid fa-tags"></i>

            Promociones

        </a>

        <a href="pedidos.php">

            <i class="fa-solid fa-box"></i>

            Mis Pedidos

        </a>

        <a href="favoritos.php">

            <i class="fa-solid fa-heart"></i>

            Favoritos

        </a>

        <a href="carrito.php">

            <i class="fa-solid fa-cart-shopping"></i>

            Mi Carrito

        </a>

        <a href="cliente_perfil.php">

            <i class="fa-solid fa-user"></i>

            Mi Perfil

        </a>

        <a
            href="../logout.php"
            class="cerrar-responsive">

            <i class="fa-solid fa-right-from-bracket"></i>

            Cerrar sesión

        </a>

    </div>

</header>
<div class="main-content">

    <!--=========================
            TOPBAR
    ==========================-->

    <header class="topbar">

        <div class="topbar-left">

            <button id="menu-toggle">

                <i class="fa-solid fa-bars"></i>

            </button>

            <div class="buscador">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input

                    type="text"

                    placeholder="Buscar...">

            </div>

        </div>

        <div class="topbar-right">

            <div class="fecha">

                <i class="fa-solid fa-calendar-days"></i>

                <span id="fechaActual">

                    <?php echo date("d/m/Y"); ?>

                </span>

            </div>

            <div class="notificaciones">

                <i class="fa-solid fa-bell"></i>

                <span class="badge">

                    5

                </span>

            </div>

            <div class="mensajes">

                <i class="fa-solid fa-envelope"></i>

                <span class="badge">

                    2

                </span>

            </div>
            <!-- PERFIL DEL USUARIO -->

            <div class="perfil">

                <img src="../../img/admin/logo2.jpeg" alt="Administrador">

                <div class="info-perfil">

                    <h4>

                        <?php

                        if (isset($_SESSION['nombre'])) {

                            echo $_SESSION['nombre'];
                        } else {

                            echo "Administrador";
                        }

                        ?>

                    </h4>

                    <span>

                        <?php

                        if (isset($_SESSION['rol'])) {

                            echo ucfirst($_SESSION['rol']);
                        } else {

                            echo "Administrador";
                        }

                        ?>

                    </span>

                </div>

                <i class="fa-solid fa-chevron-down"></i>

                <div class="menu-perfil">

                    <a href="admin_perfil.php">

                        <i class="fa-solid fa-user"></i>

                        Mi perfil

                    </a>

                    <a href="configuracion.php">

                        <i class="fa-solid fa-gear"></i>

                        Configuración

                    </a>

                    <hr>

                    <a href="../php/logout.php" class="btn-perfil btn-danger" onclick="return confirm('¿Deseas cerrar sesión?')">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Cerrar sesión
                    </a>

                </div>

            </div>

        </div>

    </header>
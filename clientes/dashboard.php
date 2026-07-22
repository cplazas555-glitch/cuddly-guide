<?php
session_start();

/*=====================================
        VALIDAR SESIÓN
======================================*/

if(!isset($_SESSION["id"])){

    header("Location: ../login.php");
    exit();

}

if($_SESSION["rol"] != "Cliente"){

    header("Location: ../login.php");
    exit();

}

require_once "../php/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mi Cuenta | FERROMINER'S</title>

    <!-- Google Fonts -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
          href="css_cliente/encabezado.css">

    <link rel="stylesheet"
          href="css_cliente/dashboard.css">

    <link rel="stylesheet"
          href="css_cliente/pie.css">

</head>

<body>

<?php include "includes/encabezado.php"; ?>

<main class="dashboard">

<!--=====================================
        HERO
======================================-->

<section class="hero-cliente">

    <div class="hero-texto">

        <span>

            Bienvenido nuevamente

        </span>

        <h1>

            Todo para tus proyectos
            comienza aquí.

        </h1>

        <p>

            Compra herramientas,
            materiales de construcción,
            pinturas, electricidad,
            plomería y mucho más,
            con la calidad de FERROMINER'S.

        </p>

        <div class="hero-botones">

            <a href="productos.php"
               class="btn-principal">

                <i class="fa-solid fa-cart-shopping"></i>

                Comprar ahora

            </a>

            <a href="pedidos.php"
               class="btn-secundario">

                Ver pedidos

            </a>

        </div>

    </div>

    <div class="hero-imagen">

        <img src="../img/banner-cliente.png"
             alt="Banner Cliente">

    </div>

</section>
<!--=====================================
        TARJETAS RESUMEN
======================================-->

<section class="resumen-dashboard">

    <div class="card-resumen">

        <div class="icono">

            <i class="fa-solid fa-box"></i>

        </div>

        <div class="contenido">

            <h2>0</h2>

            <span>Mis pedidos</span>

        </div>

    </div>

    <div class="card-resumen">

        <div class="icono">

            <i class="fa-solid fa-heart"></i>

        </div>

        <div class="contenido">

            <h2>0</h2>

            <span>Favoritos</span>

        </div>

    </div>

    <div class="card-resumen">

        <div class="icono">

            <i class="fa-solid fa-cart-shopping"></i>

        </div>

        <div class="contenido">

            <h2>0</h2>

            <span>Productos en carrito</span>

        </div>

    </div>

    <div class="card-resumen">

        <div class="icono">

            <i class="fa-solid fa-dollar-sign"></i>

        </div>

        <div class="contenido">

            <h2>$0</h2>

            <span>Total comprado</span>

        </div>

    </div>

</section>

<!--=====================================
        ACCIONES RÁPIDAS
======================================-->

<section class="acciones-rapidas">

    <h2>

        Acciones rápidas

    </h2>

    <div class="contenedor-acciones">

        <a href="productos.php" class="accion">

            <i class="fa-solid fa-store"></i>

            <h3>

                Comprar productos

            </h3>

            <p>

                Explora nuestro catálogo completo.

            </p>

        </a>

        <a href="pedidos.php" class="accion">

            <i class="fa-solid fa-box-open"></i>

            <h3>

                Mis pedidos

            </h3>

            <p>

                Consulta el estado de tus compras.

            </p>

        </a>

        <a href="perfil.php" class="accion">

            <i class="fa-solid fa-user"></i>

            <h3>

                Mi perfil

            </h3>

            <p>

                Actualiza tu información personal.

            </p>

        </a>

        <a href="favoritos.php" class="accion">

            <i class="fa-solid fa-heart"></i>

            <h3>

                Favoritos

            </h3>

            <p>

                Accede rápidamente a tus productos favoritos.

            </p>

        </a>

    </div>

</section>
<!--=====================================
        PRODUCTOS RECOMENDADOS
======================================-->

<section class="productos-destacados">

    <div class="titulo-seccion">

        <div>

            <span>Nuestras recomendaciones</span>

            <h2>Productos destacados</h2>

        </div>

        <a href="productos.php" class="ver-todos">

            Ver todos

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

    <div class="grid-productos">

        <article class="producto-card">

            <span class="etiqueta">Nuevo</span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Taladro Percutor</h3>

            <p>

                Ideal para trabajos en concreto,
                madera y metal.

            </p>

            <div class="precio">

                <strong>$350.000</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

        <article class="producto-card">

            <span class="etiqueta oferta">

                -20%

            </span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Juego de Llaves</h3>

            <p>

                Kit profesional de alta resistencia.

            </p>

            <div class="precio">

                <strong>$89.900</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

        <article class="producto-card">

            <span class="etiqueta">

                Top

            </span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Pintura Blanca</h3>

            <p>

                Excelente cubrimiento para interiores.

            </p>

            <div class="precio">

                <strong>$68.000</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

        <article class="producto-card">

            <span class="etiqueta">

                Premium

            </span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Esmeril Angular</h3>

            <p>

                Potencia y precisión para cualquier trabajo.

            </p>

            <div class="precio">

                <strong>$410.000</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

    </div>

</section>

<!--=====================================
        PROMOCIONES
======================================-->

<section class="promociones">

    <div class="promo grande">

        <div>

            <span>OFERTAS DEL MES</span>

            <h2>

                Hasta 35% de descuento
                en herramientas eléctricas

            </h2>

            <a href="productos.php">

                Comprar ahora

            </a>

        </div>

    </div>

    <div class="promo pequeña">

        <div>

            <span>FERROMINER'S</span>

            <h3>

                Materiales para construcción
                con precios especiales.

            </h3>

            <a href="productos.php">

                Ver promociones

            </a>

        </div>

    </div>

</section>
<!--=====================================
        PRODUCTOS RECOMENDADOS
======================================-->

<section class="productos-destacados">

    <div class="titulo-seccion">

        <div>

            <span>Nuestras recomendaciones</span>

            <h2>Productos destacados</h2>

        </div>

        <a href="productos.php" class="ver-todos">

            Ver todos

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

    <div class="grid-productos">

        <article class="producto-card">

            <span class="etiqueta">Nuevo</span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Taladro Percutor</h3>

            <p>

                Ideal para trabajos en concreto,
                madera y metal.

            </p>

            <div class="precio">

                <strong>$350.000</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

        <article class="producto-card">

            <span class="etiqueta oferta">

                -20%

            </span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Juego de Llaves</h3>

            <p>

                Kit profesional de alta resistencia.

            </p>

            <div class="precio">

                <strong>$89.900</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

        <article class="producto-card">

            <span class="etiqueta">

                Top

            </span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Pintura Blanca</h3>

            <p>

                Excelente cubrimiento para interiores.

            </p>

            <div class="precio">

                <strong>$68.000</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

        <article class="producto-card">

            <span class="etiqueta">

                Premium

            </span>

            <img src="../img/productos/no-image.png" alt="Producto">

            <h3>Esmeril Angular</h3>

            <p>

                Potencia y precisión para cualquier trabajo.

            </p>

            <div class="precio">

                <strong>$410.000</strong>

            </div>

            <button>

                <i class="fa-solid fa-cart-plus"></i>

                Agregar al carrito

            </button>

        </article>

    </div>

</section>

<!--=====================================
        PROMOCIONES
======================================-->

<section class="promociones">

    <div class="promo grande">

        <div>

            <span>OFERTAS DEL MES</span>

            <h2>

                Hasta 35% de descuento
                en herramientas eléctricas

            </h2>

            <a href="productos.php">

                Comprar ahora

            </a>

        </div>

    </div>

    <div class="promo pequeña">

        <div>

            <span>FERROMINER'S</span>

            <h3>

                Materiales para construcción
                con precios especiales.

            </h3>

            <a href="productos.php">

                Ver promociones

            </a>

        </div>

    </div>

</section>
<!--=====================================
        ÚLTIMOS PEDIDOS
======================================-->

<section class="ultimos-pedidos">

    <div class="titulo-seccion">

        <div>

            <span>Seguimiento</span>

            <h2>Mis últimos pedidos</h2>

        </div>

        <a href="pedidos.php" class="ver-todos">

            Ver historial

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

    <div class="tabla-pedidos">

        <table>

            <thead>

                <tr>

                    <th># Pedido</th>

                    <th>Fecha</th>

                    <th>Total</th>

                    <th>Estado</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>000125</td>

                    <td>16/07/2026</td>

                    <td>$285.000</td>

                    <td>

                        <span class="estado entregado">

                            Entregado

                        </span>

                    </td>

                </tr>

                <tr>

                    <td>000126</td>

                    <td>18/07/2026</td>

                    <td>$148.000</td>

                    <td>

                        <span class="estado enviado">

                            Enviado

                        </span>

                    </td>

                </tr>

                <tr>

                    <td>000127</td>

                    <td>20/07/2026</td>

                    <td>$92.000</td>

                    <td>

                        <span class="estado pendiente">

                            Pendiente

                        </span>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</section>

<!--=====================================
        CATEGORÍAS
======================================-->

<section class="categorias-cliente">

    <div class="titulo-seccion">

        <div>

            <span>Compra por categoría</span>

            <h2>Explora FERROMINER'S</h2>

        </div>

    </div>

    <div class="grid-categorias">

        <a href="productos.php" class="categoria">

            <i class="fa-solid fa-hammer"></i>

            <h3>Herramientas</h3>

        </a>

        <a href="productos.php" class="categoria">

            <i class="fa-solid fa-bolt"></i>

            <h3>Electricidad</h3>

        </a>

        <a href="productos.php" class="categoria">

            <i class="fa-solid fa-faucet"></i>

            <h3>Plomería</h3>

        </a>

        <a href="productos.php" class="categoria">

            <i class="fa-solid fa-paint-roller"></i>

            <h3>Pinturas</h3>

        </a>

        <a href="productos.php" class="categoria">

            <i class="fa-solid fa-house"></i>

            <h3>Construcción</h3>

        </a>

        <a href="productos.php" class="categoria">

            <i class="fa-solid fa-screwdriver-wrench"></i>

            <h3>Accesorios</h3>

        </a>

    </div>

</section>

<!--=====================================
        CONSEJOS
======================================-->

<section class="tips-ferrominers">

    <div class="tips-contenido">

        <div class="tips-texto">

            <span>Consejo del día</span>

            <h2>

                Usa siempre elementos
                de protección personal.

            </h2>

            <p>

                En FERROMINER'S nos importa tu seguridad.
                Utiliza guantes, gafas y casco cuando
                trabajes con herramientas o materiales
                de construcción.

            </p>

        </div>

        <div class="tips-imagen">

            <img src="../img/banner-ferreteria.png"
                 alt="Consejos FERROMINER'S">

        </div>

    </div>

</section>

</main>

<?php include "includes/pie.php"; ?>

<script src="js/clientes.js"></script>

</body>

</html>
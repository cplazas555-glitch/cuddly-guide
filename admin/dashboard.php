<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: ../login.php");
    exit();
}

if($_SESSION["rol"] != "Administrador"){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard | FERROMINER'S</title>

<link rel="stylesheet"
href="../css/admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<?php include "includes/topbar.php"; ?>

<div class="contenido">

<div class="titulo-pagina">

<h1>

Dashboard

</h1>

<p>

Bienvenido al Panel Administrativo de FERROMINER'S.

</p>

</div>
<!--=====================================
        TARJETAS
======================================-->

<div class="cards">

    <div class="card">

        <div class="icono-card amarillo">

            <i class="fa-solid fa-sack-dollar"></i>

        </div>

        <div class="info-card">

            <h2>$18.540.000</h2>

            <p>Ventas del Mes</p>

        </div>

    </div>

    <div class="card">

        <div class="icono-card azul">

            <i class="fa-solid fa-box"></i>

        </div>

        <div class="info-card">

            <h2>286</h2>

            <p>Productos</p>

        </div>

    </div>

    <div class="card">

        <div class="icono-card verde">

            <i class="fa-solid fa-users"></i>

        </div>

        <div class="info-card">

            <h2>145</h2>

            <p>Clientes</p>

        </div>

    </div>

    <div class="card">

        <div class="icono-card rojo">

            <i class="fa-solid fa-user-tie"></i>

        </div>

        <div class="info-card">

            <h2>12</h2>

            <p>Empleados</p>

        </div>

    </div>

</div>

<!--=====================================
        ACCESOS RÁPIDOS
======================================-->

<div class="accesos-rapidos">

    <!-- <a href="productos.php" class="acceso">

        <i class="fa-solid fa-box"></i>

        <span>Productos</span>

    </a> -->

    <a href="ventas.php" class="acceso">

        <i class="fa-solid fa-cart-shopping"></i>

        <span>Nueva Venta</span>

    </a>

    <a href="clientes.php" class="acceso">

        <i class="fa-solid fa-user-plus"></i>

        <span>Clientes</span>

    </a>

    <a href="productos.php" class="acceso">

        <i class="fa-solid fa-warehouse"></i>

        <span>Inventario</span>

    </a>

    <a href="reportes.php" class="acceso">

        <i class="fa-solid fa-chart-column"></i>

        <span>Reportes</span>

    </a>

    <a href="configuracion.php" class="acceso">

        <i class="fa-solid fa-gear"></i>

        <span>Configuración</span>

    </a>

</div>
<!--=====================================
        CONTENIDO PRINCIPAL
======================================-->

<div class="dashboard-grid">

    <!-- GRÁFICA -->

    <div class="panel grande">

        <div class="panel-header">

            <h3>

                <i class="fa-solid fa-chart-line"></i>

                Ventas Mensuales

            </h3>

        </div>

        <div class="panel-body">

            <canvas id="graficaVentas"></canvas>

        </div>

    </div>

    <!-- PRODUCTOS CON POCO STOCK -->

    <div class="panel">

        <div class="panel-header">

            <h3>

                <i class="fa-solid fa-triangle-exclamation"></i>

                Stock Bajo

            </h3>

        </div>

        <div class="panel-body">

            <table class="tabla-dashboard">

                <thead>

                    <tr>

                        <th>Producto</th>

                        <th>Stock</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Martillo Stanley</td>

                        <td class="stock-bajo">4</td>

                    </tr>

                    <tr>

                        <td>Cemento Gris</td>

                        <td class="stock-bajo">6</td>

                    </tr>

                    <tr>

                        <td>Taladro Bosch</td>

                        <td class="stock-bajo">2</td>

                    </tr>

                    <tr>

                        <td>Pintura Blanca</td>

                        <td class="stock-bajo">8</td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!--=====================================
        SEGUNDA FILA
======================================-->

<div class="dashboard-grid">

    <!-- ÚLTIMAS VENTAS -->

    <div class="panel grande">

        <div class="panel-header">

            <h3>

                <i class="fa-solid fa-cart-shopping"></i>

                Últimas Ventas

            </h3>

        </div>

        <div class="panel-body">

            <table class="tabla-dashboard">

                <thead>

                    <tr>

                        <th>Factura</th>

                        <th>Cliente</th>

                        <th>Total</th>

                        <th>Estado</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>FV-00125</td>

                        <td>Carlos Pérez</td>

                        <td>$185.000</td>

                        <td><span class="estado completada">Completada</span></td>

                    </tr>

                    <tr>

                        <td>FV-00126</td>

                        <td>Laura Gómez</td>

                        <td>$96.500</td>

                        <td><span class="estado pendiente">Pendiente</span></td>

                    </tr>

                    <tr>

                        <td>FV-00127</td>

                        <td>Juan Torres</td>

                        <td>$320.000</td>

                        <td><span class="estado completada">Completada</span></td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

    <!-- ACTIVIDAD RECIENTE -->

    <div class="panel">

        <div class="panel-header">

            <h3>

                <i class="fa-solid fa-clock-rotate-left"></i>

                Actividad Reciente

            </h3>

        </div>

        <div class="panel-body">

            <ul class="actividad">

                <li>✅ Nuevo cliente registrado.</li>

                <li>📦 Se agregó un producto.</li>

                <li>💳 Venta #00127 realizada.</li>

                <li>👤 Empleado actualizado.</li>

                <li>📋 Pedido enviado.</li>

            </ul>

        </div>

    </div>

</div>
<!--=====================================
        FOOTER
======================================-->

<footer class="footer-admin">

    <p>

        © <?php echo date("Y"); ?> FERROMINER'S |
        Panel Administrativo | Todos los derechos reservados.

    </p>

</footer>

</div>

<!-- Cierre de .contenido -->

</div>

<!-- Cierre de .main-content -->


<!--=====================================
        CHART.JS
======================================-->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('graficaVentas');

if(ctx){

    new Chart(ctx,{

        type:'line',

        data:{

            labels:['Ene','Feb','Mar','Abr','May','Jun','Jul'],

            datasets:[{

                label:'Ventas',

                data:[120,190,150,240,280,310,350],

                borderColor:'#FFD000',

                backgroundColor:'rgba(255,208,0,.2)',

                borderWidth:3,

                tension:.4,

                fill:true

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            plugins:{

                legend:{

                    display:false

                }

            },

            scales:{

                y:{

                    beginAtZero:true

                }

            }

        }

    });

}

</script>

<script src="js/admin.js"></script>

</body>

</html>
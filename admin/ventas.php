<?php
session_start();

/*=====================================
    VALIDAR SESIÓN Y ROL
======================================*/
if (!isset($_SESSION["id"]) || $_SESSION["rol"] != "Administrador") {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../php/conexion.php";

if (!$conn) {
    die("Error al conectar con la base de datos.");
}

/*=====================================
    FILTROS Y BÚSQUEDA
======================================*/
$buscar = isset($_GET['buscar']) ? $conn->real_escape_string(trim($_GET['buscar'])) : '';
$estado = isset($_GET['estado']) ? $conn->real_escape_string($_GET['estado']) : '';
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';

$where = [];

if (!empty($buscar)) {
    $where[] = "(v.venta_id LIKE '%$buscar%' OR CONCAT(u.nombre, ' ', u.apellido) LIKE '%$buscar%')";
}

if (!empty($estado)) {
    $where[] = "v.estado = '$estado'";
}

if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $where[] = "DATE(v.fecha) BETWEEN '$fecha_inicio' AND '$fecha_fin'";
}

$whereSql = '';
if (count($where) > 0) {
    $whereSql = "WHERE " . implode(' AND ', $where);
}

/*=====================================
    MÉTRICAS
======================================*/
$sqlMetricas = "SELECT
                    COUNT(*) total_ventas,
                    IFNULL(SUM(CASE WHEN estado='Pagada' THEN total ELSE 0 END), 0) ingresos,
                    IFNULL(SUM(CASE WHEN estado='Pendiente' THEN 1 ELSE 0 END), 0) pendientes,
                    IFNULL(SUM(CASE WHEN estado='Anulada' THEN 1 ELSE 0 END), 0) anuladas
                FROM ventas";

$metricas = $conn->query($sqlMetricas)->fetch_assoc();

/*=====================================
    CONSULTA PRINCIPAL
======================================*/
$sqlVentas = "SELECT
                v.venta_id,
                v.fecha,
                CONCAT(e.nombre, ' ', e.apellido) AS empleado,
                v.subtotal,
                v.iva,
                v.descuento,
                v.total,
                v.estado
            FROM ventas v
            LEFT JOIN usuarios e ON e.usuario_id = v.empleado_id
            $whereSql
            ORDER BY v.venta_id DESC";

$resultado = $conn->query($sqlVentas);

if (!$resultado) {
    die("Error en la consulta de ventas: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas | FERROMINER'S</title>

    <!-- Hojas de Estilos compartidas con la vista de productos -->
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="css_admin/productos.css">
    <link rel="stylesheet" href="css_admin/ventas.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include "includes/sidebar.php"; ?>
    <?php include "includes/topbar.php"; ?>

    <div class="contenido">

        <!--=====================================
            TÍTULO
        ======================================-->
        <div class="titulo-pagina">
            <h1>
                <i class="fa-solid fa-cart-shopping"></i>
                Gestión de Ventas
            </h1>
            <p>
                Control y seguimiento de ventas, facturación y movimientos comerciales.
            </p>
        </div>

        <!--=====================================
            TARJETAS RESUMEN
        ======================================-->
        <div class="tarjetas-resumen">
            <div class="tarjeta-info" style="border-left: 4px solid #3b82f6;">
                <h3>Total Ventas</h3>
                <p><?php echo $metricas['total_ventas']; ?></p>
            </div>

            <div class="tarjeta-info" style="border-left: 4px solid #16a34a;">
                <h3>Ingresos</h3>
                <p style="color:#16a34a;">
                    $<?php echo number_format($metricas['ingresos'], 0, ',', '.'); ?>
                </p>
            </div>

            <div class="tarjeta-info" style="border-left: 4px solid #eab308;">
                <h3>Pendientes</h3>
                <p style="color:#d97706;"><?php echo $metricas['pendientes']; ?></p>
            </div>

            <div class="tarjeta-info" style="border-left: 4px solid #ef4444;">
                <h3>Anuladas</h3>
                <p style="color:#dc2626;"><?php echo $metricas['anuladas']; ?></p>
            </div>
        </div>

        <!--=====================================
            FILTROS Y BARRA SUPERIOR
        ======================================-->
        <form method="GET" action="ventas.php" class="barra-productos">
            <div class="filtros">
                <div class="buscar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="buscar" placeholder="Factura o cliente" value="<?php echo htmlspecialchars($buscar); ?>">
                </div>

                <select name="estado" class="select-filtro">
                    <option value="">Todos los estados</option>
                    <option value="Pagada" <?php echo ($estado == "Pagada") ? "selected" : ""; ?>>Pagada</option>
                    <option value="Pendiente" <?php echo ($estado == "Pendiente") ? "selected" : ""; ?>>Pendiente</option>
                    <option value="Anulada" <?php echo ($estado == "Anulada") ? "selected" : ""; ?>>Anulada</option>
                </select>

                <input type="date" name="fecha_inicio" class="input-fecha" value="<?php echo $fecha_inicio; ?>">
                <input type="date" name="fecha_fin" class="input-fecha" value="<?php echo $fecha_fin; ?>">

                <button type="submit" class="btn-filtrar">
                    <i class="fa-solid fa-filter"></i> Filtrar
                </button>

                <a href="ventas.php" class="btn-limpiar">
                    <i class="fa-solid fa-rotate-left"></i> Limpiar
                </a>
            </div>

            <div>
                <a href="nueva_venta.php" class="btn-nuevo">
                    <i class="fa-solid fa-plus"></i> Nueva Venta
                </a>
            </div>
        </form>

        <!--=====================================
            TABLA CON ESTILOS DE PRODUCTOS
        ======================================-->
        <div class="tabla-contenedor tabla-responsive">
            <table class="tabla-productos">
                <thead>
                    <tr>
                        <th style="width: 80px;"># Venta</th>
                        <th>Fecha</th>
                        <th>Atendido Por</th>
                        <th>Subtotal</th>
                        <th>IVA</th>
                        <th>Descuento</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($resultado && $resultado->num_rows > 0) {
                        while ($venta = $resultado->fetch_assoc()) {
                            
                            // Normalización de Clases de Badges como Productos
                            if ($venta['estado'] == 'Pagada') {
                                $badgeClass = "estado activo";
                            } elseif ($venta['estado'] == 'Pendiente') {
                                $badgeClass = "estado pendiente";
                            } else {
                                $badgeClass = "estado inactivo";
                            }
                    ?>
                            <tr>
                                <td class="texto-destacado">
                                    <strong>#<?php echo $venta['venta_id']; ?></strong>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($venta['fecha'])); ?></td>
                                <td><?php echo htmlspecialchars($venta['empleado'] ?? 'Sistema/Admin'); ?></td>
                                <td>$<?php echo number_format($venta['subtotal'], 0, ',', '.'); ?></td>
                                <td>$<?php echo number_format($venta['iva'], 0, ',', '.'); ?></td>
                                <td>$<?php echo number_format($venta['descuento'], 0, ',', '.'); ?></td>
                                <td class="precio-destacado">
                                    <strong>$<?php echo number_format($venta['total'], 0, ',', '.'); ?></strong>
                                </td>
                                <td>
                                    <span class="<?php echo $badgeClass; ?>">
                                        <?php echo $venta['estado']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="acciones-tabla" style="display: flex; gap: 6px; justify-content: center;">
                                        <!-- Ver detalle -->
                                        <button class="btn-ver" onclick="verDetalle(<?php echo $venta['venta_id']; ?>)" title="Ver Detalle">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <!-- PDF Factura -->
                                        <a href="../php/ventas/generar_factura.php?id=<?php echo $venta['venta_id']; ?>" target="_blank" class="btn-editar" title="Factura PDF">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </a>

                                        <!-- Anular -->
                                        <?php if ($venta['estado'] != 'Anulada') { ?>
                                            <button class="btn-eliminar" onclick="anularVenta(<?php echo $venta['venta_id']; ?>)" title="Anular Venta">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="10" class="sin-registros" style="text-align: center; padding: 2rem;">
                                <i class="fa-solid fa-box-open" style="font-size: 2rem; color: #94a3b8; display: block; margin-bottom: 0.5rem;"></i>
                                No existen ventas registradas bajo estos criterios.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!--=====================================
            MODAL DETALLE DE VENTA
        ======================================-->
        <div class="modal" id="modalDetalleVenta" style="display:none;">
            <div class="modal-contenido" style="max-width:700px;">
                <div class="modal-header">
                    <h2><i class="fa-solid fa-receipt"></i> Detalle de Venta</h2>
                    <span class="cerrar-modal" onclick="cerrarModal('modalDetalleVenta')">&times;</span>
                </div>
                <div id="detalleVentaContenido" style="margin-top:1rem;">
                    <!-- Se llena dinámicamente vía JS -->
                </div>
            </div>
        </div>

        <footer class="footer-admin">
            <p>© <?php echo date("Y"); ?> FERROMINER'S | Panel Administrativo</p>
        </footer>

    </div>

    <!--=====================================
        JAVASCRIPT Y FUNCIONES
    ======================================-->
    <script>
        function verDetalle(ventaId) {
            const contenedor = document.getElementById('detalleVentaContenido');
            contenedor.innerHTML = '<p style="text-align:center; padding:1rem;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando detalle...</p>';
            document.getElementById('modalDetalleVenta').style.display = 'flex';

            fetch('../php/ventas/obtener_detalle.php?id=' + ventaId)
                .then(response => response.text())
                .then(data => {
                    contenedor.innerHTML = data;
                })
                .catch(() => {
                    contenedor.innerHTML = '<p style="color:red; text-align:center;">Error al cargar el detalle.</p>';
                });
        }

        function anularVenta(id) {
            if (confirm('¿Desea anular esta venta? Los productos devueltos reintegrarán su stock.')) {
                window.location.href = '../php/ventas/anular_venta.php?id=' + id;
            }
        }

        function cerrarModal(idModal) {
            document.getElementById(idModal).style.display = 'none';
        }
    </script>

</body>

</html>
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
        FILTROS Y ORDENAMIENTO
======================================*/
$buscar = isset($_GET['buscar']) ? $conn->real_escape_string(trim($_GET['buscar'])) : '';
$categoria_filtro = isset($_GET['categoria']) ? $conn->real_escape_string($_GET['categoria']) : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'p.nombre_ASC';

// Determinar el ORDER BY seguro
switch ($orden) {
    case 'stock_ASC':
        $orderBy = 'p.stock ASC';
        break;
    case 'stock_DESC':
        $orderBy = 'p.stock DESC';
        break;
    case 'categoria_ASC':
        $orderBy = 'categoria ASC';
        break;
    case 'nombre_DESC':
        $orderBy = 'p.nombre DESC';
        break;
    default:
        $orderBy = 'p.nombre ASC';
        break;
}

// Construcción de consulta dinámica
$where = ["p.estado = 'Activo'"];
if (!empty($buscar)) {
    $where[] = "(p.codigo LIKE '%$buscar%' OR p.nombre LIKE '%$buscar%')";
}
if (!empty($categoria_filtro)) {
    $where[] = "p.categoria_id = '$categoria_filtro'";
}
$whereSql = "WHERE " . implode(" AND ", $where);

/*=====================================
        CONSULTA PRINCIPAL DE INVENTARIO
======================================*/
$sqlInventario = "SELECT
                    p.producto_id,
                    p.codigo,
                    p.nombre,
                    p.precio_compra,
                    p.precio_venta,
                    p.stock,
                    p.stock_minimo,
                    p.imagen,
                    c.categoria_id,
                    c.nombre AS categoria,
                    pr.proveedor_id,
                    pr.nombre AS proveedor
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.categoria_id
                INNER JOIN proveedores pr ON p.proveedor_id = pr.proveedor_id
                $whereSql
                ORDER BY $orderBy";

$resultado = $conn->query($sqlInventario);

/*=====================================
        MÉTRICAS DE ALERTAS
======================================*/
$sqlAlertas = "SELECT 
                COUNT(*) as total_productos,
                SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) as agotados,
                SUM(CASE WHEN stock > 0 AND stock <= stock_minimo THEN 1 ELSE 0 END) as stock_bajo
              FROM productos WHERE estado = 'Activo'";
$metricas = $conn->query($sqlAlertas)->fetch_assoc();

/*=====================================
        CATEGORÍAS PARA EL FILTRO
======================================*/
$categorias = $conn->query("SELECT categoria_id, nombre FROM categorias WHERE estado='Activa' ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | FERROMINER'S</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="css_admin/productos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include "includes/sidebar.php"; ?>
    <?php include "includes/topbar.php"; ?>

    <div class="contenido">

        <div class="titulo-pagina">
            <h1><i class="fa-solid fa-boxes-stacked"></i> Control de Inventario</h1>
            <p>Monitoreo de existencias, ajustes manuales y estado del stock en tiempo real.</p>
        </div>

        <!--=====================================
            TARJETAS DE ALERTAS DE STOCK
    ======================================-->
        <div class="tarjetas-resumen" style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
            <div class="tarjeta-info" style="background:#fff; padding:1rem; border-radius:8px; flex:1; border-left: 4px solid #3b82f6; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                <h3>Total Productos</h3>
                <p style="font-size:1.5rem; font-weight:bold;"><?php echo $metricas['total_productos']; ?></p>
            </div>
            <div class="tarjeta-info" style="background:#fff; padding:1rem; border-radius:8px; flex:1; border-left: 4px solid #eab308; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                <h3>Stock Bajo</h3>
                <p style="font-size:1.5rem; font-weight:bold; color:#d97706;"><?php echo $metricas['stock_bajo']; ?></p>
            </div>
            <div class="tarjeta-info" style="background:#fff; padding:1rem; border-radius:8px; flex:1; border-left: 4px solid #ef4444; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                <h3>Agotados</h3>
                <p style="font-size:1.5rem; font-weight:bold; color:#dc2626;"><?php echo $metricas['agotados']; ?></p>
            </div>
        </div>

        <!--=====================================
            BARRA DE BÚSQUEDA Y FILTROS
    ======================================-->
        <form method="GET" action="inventario.php" class="barra-productos" style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
            <div class="filtros" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

                <!-- Búsqueda -->
                <div class="buscar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="buscar" placeholder="Código o producto..." value="<?php echo htmlspecialchars($buscar); ?>">
                </div>

                <!-- Categoria -->
                <select name="categoria" onchange="this.form.submit()" style="padding:8px; border-radius:6px; border:1px solid #ccc;">
                    <option value="">Todas las Categorías</option>
                    <?php while ($cat = $categorias->fetch_assoc()) { ?>
                        <option value="<?php echo $cat['categoria_id']; ?>" <?php echo $categoria_filtro == $cat['categoria_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                    <?php } ?>
                </select>

                <!-- Ordenar -->
                <select name="orden" onchange="this.form.submit()" style="padding:8px; border-radius:6px; border:1px solid #ccc;">
                    <option value="nombre_ASC" <?php echo $orden == 'nombre_ASC' ? 'selected' : ''; ?>>Nombre (A-Z)</option>
                    <option value="nombre_DESC" <?php echo $orden == 'nombre_DESC' ? 'selected' : ''; ?>>Nombre (Z-A)</option>
                    <option value="stock_ASC" <?php echo $orden == 'stock_ASC' ? 'selected' : ''; ?>>Menor Stock</option>
                    <option value="stock_DESC" <?php echo $orden == 'stock_DESC' ? 'selected' : ''; ?>>Mayor Stock</option>
                    <option value="categoria_ASC" <?php echo $orden == 'categoria_ASC' ? 'selected' : ''; ?>>Categoría</option>
                </select>

                <a href="productos.php" style="padding:8px 12px; background:#6b7280; color:#fff; border-radius:6px; text-decoration:none;">Limpiar</a>
            </div>

            <!-- Exportación -->
            <div class="acciones-exportar">
                <a href="../php/exportar_inventario_excel.php" class="btn-excel" style="padding:8px 12px; background:#16a34a; color:#fff; border-radius:6px; text-decoration:none; margin-right:5px;">
                    <i class="fa-solid fa-file-excel"></i> Excel
                </a>
                <a href="../php/exportar_inventario_pdf.php" target="_blank" class="btn-pdf" style="padding:8px 12px; background:#dc2626; color:#fff; border-radius:6px; text-decoration:none;">
                    <i class="fa-solid fa-file-pdf"></i> PDF
                </a>
            </div>
        </form>

        <!--=====================================
            TABLA DE INVENTARIO
    ======================================-->
        <div class="tabla-contenedor" style="margin-top:1rem;">
            <table class="tabla-productos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>P. Compra</th>
                        <th>P. Venta</th>
                        <th>Stock Actual</th>
                        <th>Stock Mín.</th>
                        <th>Estado Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado && $resultado->num_rows > 0) {
                        while ($fila = $resultado->fetch_assoc()) {

                            /* Cálculo Dinámico del Estado */
                            if ($fila['stock'] == 0) {
                                $badgeClass = "estado inactivo"; // estilo rojo
                                $estadoTexto = "Agotado";
                            } elseif ($fila['stock'] <= $fila['stock_minimo']) {
                                $badgeClass = "estado pendiente"; // estilo amarillo/alerta
                                $estadoTexto = "Stock bajo";
                            } else {
                                $badgeClass = "estado activo"; // estilo verde
                                $estadoTexto = "Disponible";
                            }
                    ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($fila["codigo"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                                <td><?php echo htmlspecialchars($fila["categoria"]); ?></td>
                                <td><?php echo htmlspecialchars($fila["proveedor"]); ?></td>
                                <td>$<?php echo number_format($fila["precio_compra"], 0, ",", "."); ?></td>
                                <td>$<?php echo number_format($fila["precio_venta"], 0, ",", "."); ?></td>
                                <td style="font-weight:bold;"><?php echo $fila["stock"]; ?></td>
                                <td><?php echo $fila["stock_minimo"]; ?></td>
                                <td>
                                    <span class="<?php echo $badgeClass; ?>" style="padding: 4px 8px; border-radius: 12px; font-weight: 500;">
                                        <?php echo $estadoTexto; ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Ver detalle -->
                                    <button class="btn-ver" data-id="<?php echo $fila["producto_id"]; ?>" title="Ver Detalles">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    <!-- Ajuste manual de inventario -->
                                    <button class="btn-editar" onclick="abrirModalAjuste(<?php echo $fila['producto_id']; ?>, '<?php echo addslashes($fila['nombre']); ?>', <?php echo $fila['stock']; ?>)" title="Ajustar Stock" style="background-color:#f59e0b;">
                                        <i class="fa-solid fa-sliders"></i>
                                    </button>

                                    <!-- Historial de movimientos del producto -->
                                    <button class="btn-historial" onclick="verHistorial(<?php echo $fila['producto_id']; ?>)" title="Historial Movimientos" style="padding:6px 10px; background:#4f46e5; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="10" style="text-align: center;">No se encontraron registros en inventario.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <footer class="footer-admin">
            <p>© <?php echo date("Y"); ?> FERROMINER'S | Panel Administrativo</p>
        </footer>

    </div>

    <!--=====================================
        MODAL: AJUSTE DE INVENTARIO
======================================-->
    <div class="modal" id="modalAjuste">
        <div class="modal-contenido" style="max-width:450px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-sliders"></i> Ajuste de Stock</h2>
                <span class="cerrar-modal" onclick="cerrarModal('modalAjuste')">&times;</span>
            </div>
            <form action="../php/inventario/guardar_ajuste.php" method="POST">
                <input type="hidden" name="producto_id" id="ajuste_producto_id">

                <div style="margin-bottom:1rem;">
                    <label><strong>Producto:</strong></label>
                    <p id="ajuste_nombre_producto" style="color:#4b5563; font-weight:500;"></p>
                </div>

                <div style="margin-bottom:1rem;">
                    <label>Stock Actual:</label>
                    <input type="text" id="ajuste_stock_actual" disabled style="width:100%; padding:8px; background:#f3f4f6; border:1px solid #ccc;">
                </div>

                <div style="margin-bottom:1rem;">
                    <label>Tipo de Ajuste:</label>
                    <select name="tipo_movimiento" required style="width:100%; padding:8px; border:1px solid #ccc;">
                        <option value="Entrada">Entrada (+) Incremento por conteo/corrección</option>
                        <option value="Salida">Salida (-) Merma, daño o pérdida</option>
                    </select>
                </div>

                <div style="margin-bottom:1rem;">
                    <label>Cantidad a Ajustar:</label>
                    <input type="number" name="cantidad" min="1" required style="width:100%; padding:8px; border:1px solid #ccc;">
                </div>

                <div style="margin-bottom:1rem;">
                    <label>Motivo / Observación:</label>
                    <textarea name="motivo" rows="3" required placeholder="Ej. Daño de empaque, inventario físico erróneo..." style="width:100%; padding:8px; border:1px solid #ccc;"></textarea>
                </div>

                <div class="botones-form" style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" class="btn-cancelar" onclick="cerrarModal('modalAjuste')">Cancelar</button>
                    <button type="submit" class="btn-guardar"><i class="fa-solid fa-floppy-disk"></i> Aplicar Ajuste</button>
                </div>
            </form>
        </div>
    </div>

    <!--=====================================
        MODAL: HISTORIAL DE MOVIMIENTOS
======================================-->
    <div class="modal" id="modalHistorial">
        <div class="modal-contenido" style="max-width:700px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-clock-rotate-left"></i> Historial de Movimientos</h2>
                <span class="cerrar-modal" onclick="cerrarModal('modalHistorial')">&times;</span>
            </div>
            <div id="contenedorHistorial" style="max-height:400px; overflow-y:auto; margin-top:1rem;">
                <!-- Carga de registros dinámica vía JavaScript/AJAX -->
            </div>
        </div>
    </div>

    <script src="../js/productos.js"></script>
    <script>
        function abrirModalAjuste(id, nombre, stockActual) {
            document.getElementById('ajuste_producto_id').value = id;
            document.getElementById('ajuste_nombre_producto').innerText = nombre;
            document.getElementById('ajuste_stock_actual').value = stockActual;
            document.getElementById('modalAjuste').style.display = 'flex';
        }

        function verHistorial(productoId) {
            const contenedor = document.getElementById('contenedorHistorial');
            contenedor.innerHTML = '<p style="text-align:center;">Cargando historial...</p>';
            document.getElementById('modalHistorial').style.display = 'flex';

            fetch(`../php/inventario/obtener_historial.php?producto_id=${productoId}`)
                .then(response => response.text())
                .then(data => {
                    contenedor.innerHTML = data;
                })
                .catch(err => {
                    contenedor.innerHTML = '<p style="color:red; text-align:center;">Error al cargar el historial.</p>';
                });
        }

        function cerrarModal(idModal) {
            document.getElementById(idModal).style.display = 'none';
        }
    </script>

</body>

</html>
<?php
session_start();

/*=====================================
        VALIDAR SESIÓN Y ROL
======================================*/
if(!isset($_SESSION["id"]) || $_SESSION["rol"] != "Administrador"){
    header("Location: ../login.php");
    exit();
}

require_once __DIR__."/conexion.php";

if(!$conn){
    die("Error al conectar con la base de datos.");
}

/*=====================================
        CONSULTAR DATOS DE INVENTARIO
======================================*/
$sql = "SELECT
            p.codigo,
            p.nombre AS producto,
            c.nombre AS categoria,
            pr.nombre AS proveedor,
            p.precio_compra,
            p.precio_venta,
            p.stock,
            p.stock_minimo,
            p.estado
        FROM productos p
        INNER JOIN categorias c ON p.categoria_id = c.categoria_id
        INNER JOIN proveedores pr ON p.proveedor_id = pr.proveedor_id
        WHERE p.estado = 'Activo'
        ORDER BY p.nombre ASC";

$resultado = $conn->query($sql);

/*=====================================
        CABECERAS PARA DESCARGA EXCEL
======================================*/
$fechaActual = date("Y-m-d_H-i");
$nombreArchivo = "Inventario_FERROMINERS_{$fechaActual}.xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename={$nombreArchivo}");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!-- Estructura HTML que Excel interpreta como hoja de cálculo -->
<meta charset="UTF-8">
<table border="1" style="border-collapse: collapse; font-family: Arial, sans-serif;">
    <thead>
        <tr style="background-color: #1e293b; color: #ffffff; text-align: center; font-weight: bold;">
            <th colspan="9" style="font-size: 16px; padding: 10px;">REPORTE GENERAL DE INVENTARIO - FERROMINER'S</th>
        </tr>
        <tr style="background-color: #334155; color: #ffffff;">
            <th style="padding: 8px;">Código</th>
            <th style="padding: 8px;">Producto</th>
            <th style="padding: 8px;">Categoría</th>
            <th style="padding: 8px;">Proveedor</th>
            <th style="padding: 8px;">P. Compra</th>
            <th style="padding: 8px;">P. Venta</th>
            <th style="padding: 8px;">Stock Actual</th>
            <th style="padding: 8px;">Stock Mínimo</th>
            <th style="padding: 8px;">Estado Inventario</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if($resultado && $resultado->num_rows > 0){
        while($fila = $resultado->fetch_assoc()){
            
            // Determinar estado de stock
            if($fila['stock'] == 0){
                $estadoStock = "Agotado";
                $bgEstado = "#fecaca"; // Rojo claro
            } elseif($fila['stock'] <= $fila['stock_minimo']) {
                $estadoStock = "Stock bajo";
                $bgEstado = "#fef08a"; // Amarillo claro
            } else {
                $estadoStock = "Disponible";
                $bgEstado = "#bbf7d0"; // Verde claro
            }
    ?>
        <tr>
            <td style="text-align: center;"><?php echo htmlspecialchars($fila['codigo']); ?></td>
            <td><?php echo htmlspecialchars($fila['producto']); ?></td>
            <td><?php echo htmlspecialchars($fila['categoria']); ?></td>
            <td><?php echo htmlspecialchars($fila['proveedor']); ?></td>
            <td style="text-align: right;">$<?php echo number_format($fila['precio_compra'], 0, ',', '.'); ?></td>
            <td style="text-align: right;">$<?php echo number_format($fila['precio_venta'], 0, ',', '.'); ?></td>
            <td style="text-align: center; font-weight: bold;"><?php echo $fila['stock']; ?></td>
            <td style="text-align: center;"><?php echo $fila['stock_minimo']; ?></td>
            <td style="text-align: center; background-color: <?php echo $bgEstado; ?>;"><?php echo $estadoStock; ?></td>
        </tr>
    <?php
        }
    }
    ?>
    </tbody>
</table>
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
        CONSULTA PRODUCTOS
======================================*/
$sql = "SELECT
            p.codigo,
            p.nombre AS producto,
            c.nombre AS categoria,
            pr.nombre AS proveedor,
            p.precio_compra,
            p.precio_venta,
            p.stock,
            p.stock_minimo
        FROM productos p
        INNER JOIN categorias c ON p.categoria_id = c.categoria_id
        INNER JOIN proveedores pr ON p.proveedor_id = pr.proveedor_id
        WHERE p.estado = 'Activo'
        ORDER BY p.nombre ASC";

$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte_Inventario_FERROMINERS_<?php echo date('Ymd'); ?></title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
        }
        body {
            padding: 30px;
            background-color: #ffffff;
            color: #1e293b;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 22px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .header p {
            font-size: 12px;
            color: #64748b;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 12px;
            background: #f8fafc;
            padding: 10px;
            border-radius: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Badges de estado */
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-disponible { background-color: #dcfce7; color: #166534; }
        .badge-bajo { background-color: #fef9c3; color: #854d0e; }
        .badge-agotado { background-color: #fee2e2; color: #991b1b; }

        /* REGLAS PARA IMPRESIÓN A PDF */
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            @page {
                size: A4 portrait;
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

    <!-- Botón flotante para previsualizar antes de imprimir/guardar -->
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print();" style="padding: 10px 18px; background-color: #0f172a; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            🖨️ Guardar como PDF / Imprimir
        </button>
    </div>

    <!-- Encabezado del reporte -->
    <div class="header">
        <div>
            <h1>FERROMINER'S</h1>
            <p>Reporte Oficial de Control de Inventario</p>
        </div>
        <div class="text-right">
            <p><strong>Fecha de Emisión:</strong> <?php echo date("d/m/Y"); ?></p>
            <p><strong>Hora:</strong> <?php echo date("H:i A"); ?></p>
        </div>
    </div>

    <!-- Tabla de datos -->
    <table>
        <thead>
            <tr>
                <th class="text-center">Código</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Proveedor</th>
                <th class="text-right">P. Compra</th>
                <th class="text-right">P. Venta</th>
                <th class="text-center">Stock</th>
                <th class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if($resultado && $resultado->num_rows > 0){
            while($fila = $resultado->fetch_assoc()){
                if($fila['stock'] == 0){
                    $estadoTexto = "Agotado";
                    $badgeClass = "badge-agotado";
                } elseif($fila['stock'] <= $fila['stock_minimo']){
                    $estadoTexto = "Stock bajo";
                    $badgeClass = "badge-bajo";
                } else {
                    $estadoTexto = "Disponible";
                    $badgeClass = "badge-disponible";
                }
        ?>
            <tr>
                <td class="text-center"><strong><?php echo htmlspecialchars($fila['codigo']); ?></strong></td>
                <td><?php echo htmlspecialchars($fila['producto']); ?></td>
                <td><?php echo htmlspecialchars($fila['categoria']); ?></td>
                <td><?php echo htmlspecialchars($fila['proveedor']); ?></td>
                <td class="text-right">$<?php echo number_format($fila['precio_compra'], 0, ',', '.'); ?></td>
                <td class="text-right">$<?php echo number_format($fila['precio_venta'], 0, ',', '.'); ?></td>
                <td class="text-center"><strong><?php echo $fila['stock']; ?></strong></td>
                <td class="text-center">
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $estadoTexto; ?></span>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="8" class="text-center">No hay productos registrados en el inventario.</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <script>
        // Lanza automáticamente el cuadro de diálogo para "Guardar como PDF" al abrir la página
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
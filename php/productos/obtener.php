<?php

require_once "../conexion.php";

if(!isset($_GET["id"])){

    echo json_encode([
        "error"=>"ID no recibido"
    ]);

    exit();

}

$producto_id = intval($_GET["id"]);

$sql = "SELECT

            p.*,

            c.nombre AS categoria,

            pr.nombre AS proveedor

        FROM productos p

        INNER JOIN categorias c

            ON p.categoria_id = c.categoria_id

        INNER JOIN proveedores pr

            ON p.proveedor_id = pr.proveedor_id

        WHERE p.producto_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$producto_id);

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows>0){

    $fila = $resultado->fetch_assoc();

    echo json_encode($fila);

}else{

    echo json_encode([
        "error"=>"Producto no encontrado"
    ]);

}

$stmt->close();

$conn->close();

?>
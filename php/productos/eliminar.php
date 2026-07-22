<?php

require_once "../conexion.php";

if(!isset($_GET["id"])){

    header("Location: ../../admin/productos.php");
    exit();

}

$producto_id = intval($_GET["id"]);

/*=====================================
        OBTENER IMAGEN
======================================*/

$sql = "SELECT imagen
        FROM productos
        WHERE producto_id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$producto_id);

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows>0){

    $producto = $resultado->fetch_assoc();

    if(!empty($producto["imagen"])){

        $ruta = "../../img/productos/".$producto["imagen"];

        if(file_exists($ruta)){

            unlink($ruta);

        }

    }

}

$stmt->close();

/*=====================================
        ELIMINAR PRODUCTO
======================================*/

$sql = "DELETE
        FROM productos
        WHERE producto_id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$producto_id);

if($stmt->execute()){

    header("Location: ../../admin/productos.php?eliminado=1");

}else{

    echo "Error al eliminar: ".$stmt->error;

}

$stmt->close();

$conn->close();

exit();

?>
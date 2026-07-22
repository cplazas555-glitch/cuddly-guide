<?php

require_once "../conexion.php";

if($_SERVER["REQUEST_METHOD"] != "POST"){
    exit();
}

/*=====================================
        RECIBIR DATOS
======================================*/

$producto_id    = intval($_POST["producto_id"]);

$codigo         = trim($_POST["codigo"]);
$nombre         = trim($_POST["nombre"]);
$descripcion    = trim($_POST["descripcion"]);

$precio_compra  = floatval($_POST["precio_compra"]);
$precio_venta   = floatval($_POST["precio_venta"]);

$stock          = intval($_POST["stock"]);
$stock_minimo   = intval($_POST["stock_minimo"]);

$categoria_id   = intval($_POST["categoria_id"]);
$proveedor_id   = intval($_POST["proveedor_id"]);

$estado         = $_POST["estado"];

/*=====================================
        VALIDAR CÓDIGO REPETIDO
======================================*/

$sql = "SELECT producto_id
        FROM productos
        WHERE codigo=?
        AND producto_id<>?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("si",$codigo,$producto_id);

$stmt->execute();

$stmt->store_result();

if($stmt->num_rows>0){

    die("Ya existe otro producto con ese código.");

}

$stmt->close();

/*=====================================
        IMAGEN
======================================*/

$imagen = "";

if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){

    $carpeta="../../img/productos/";

    if(!is_dir($carpeta)){
        mkdir($carpeta,0777,true);
    }

    $extension = pathinfo($_FILES["imagen"]["name"],PATHINFO_EXTENSION);

    $nombreImagen = time().".".$extension;

    move_uploaded_file(

        $_FILES["imagen"]["tmp_name"],

        $carpeta.$nombreImagen

    );

    $imagen = $nombreImagen;

}

/*=====================================
        ACTUALIZAR
======================================*/

if($imagen!=""){

    $sql = "UPDATE productos SET

        codigo=?,
        nombre=?,
        descripcion=?,
        precio_compra=?,
        precio_venta=?,
        stock=?,
        stock_minimo=?,
        imagen=?,
        categoria_id=?,
        proveedor_id=?,
        estado=?

        WHERE producto_id=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "sssddiisiisi",

        $codigo,
        $nombre,
        $descripcion,
        $precio_compra,
        $precio_venta,
        $stock,
        $stock_minimo,
        $imagen,
        $categoria_id,
        $proveedor_id,
        $estado,
        $producto_id

    );

}else{

    $sql = "UPDATE productos SET

        codigo=?,
        nombre=?,
        descripcion=?,
        precio_compra=?,
        precio_venta=?,
        stock=?,
        stock_minimo=?,
        categoria_id=?,
        proveedor_id=?,
        estado=?

        WHERE producto_id=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "sssddiisi si",

        $codigo,
        $nombre,
        $descripcion,
        $precio_compra,
        $precio_venta,
        $stock,
        $stock_minimo,
        $categoria_id,
        $proveedor_id,
        $estado,
        $producto_id

    );

}

/*=====================================
        EJECUTAR
======================================*/

if($stmt->execute()){

    header("Location: ../../admin/productos.php");

}else{

    echo "Error al actualizar: ".$stmt->error;

}

$stmt->close();

$conn->close();

?>
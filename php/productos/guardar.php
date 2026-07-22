<?php

require_once "../conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit();
}

/*=====================================
        RECIBIR DATOS
======================================*/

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
        VALIDAR CÓDIGO
======================================*/

$consulta = $conn->prepare("SELECT producto_id
                            FROM productos
                            WHERE codigo=?");

$consulta->bind_param("s",$codigo);

$consulta->execute();

$consulta->store_result();

if($consulta->num_rows>0){

    die("Ya existe un producto con ese código.");

}

/*=====================================
        SUBIR IMAGEN
======================================*/

$imagen="";

if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){

    $carpeta="../../img/productos/";

    if(!is_dir($carpeta)){
        mkdir($carpeta,0777,true);
    }

    $extension=pathinfo($_FILES["imagen"]["name"],PATHINFO_EXTENSION);

    $nombreImagen=time().".".$extension;

    move_uploaded_file(

        $_FILES["imagen"]["tmp_name"],

        $carpeta.$nombreImagen

    );

    $imagen=$nombreImagen;

}

/*=====================================
        INSERTAR
======================================*/

$sql="INSERT INTO productos(

        codigo,
        nombre,
        descripcion,
        precio_compra,
        precio_venta,
        stock,
        stock_minimo,
        imagen,
        categoria_id,
        proveedor_id,
        estado

      )

VALUES(

?,?,?,?,?,?,?,?,?,?,?

)";

$stmt=$conn->prepare($sql);

$stmt->bind_param(

    "sssddiisiis",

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
    $estado

);

if($stmt->execute()){

    header("Location: ../../admin/productos.php");

}else{

    echo "Error al guardar: ".$stmt->error;

}

$stmt->close();

$conn->close();

?>
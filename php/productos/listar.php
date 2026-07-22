<?php

require_once "../conexion.php";

$sql = "SELECT

            p.producto_id,
            p.codigo,
            p.nombre,
            p.precio_venta,
            p.stock,
            p.estado,
            p.imagen,

            c.nombre AS categoria

        FROM productos p

        LEFT JOIN categorias c
        ON p.categoria_id = c.categoria_id

        ORDER BY p.producto_id DESC";

$resultado = $conn->query($sql);

if($resultado->num_rows>0){

    while($fila=$resultado->fetch_assoc()){

?>

<tr>

    <td><?php echo $fila["codigo"]; ?></td>

    <td>

        <?php

        if(!empty($fila["imagen"])){

        ?>

        <img
        src="../img/productos/<?php echo $fila["imagen"]; ?>"
        class="img-producto">

        <?php

        }else{

        ?>

        <img
        src="../img/productos/no-image.png"
        class="img-producto">

        <?php } ?>

    </td>

    <td><?php echo $fila["nombre"]; ?></td>

    <td><?php echo $fila["categoria"]; ?></td>

    <td>

        $

        <?php echo number_format($fila["precio_venta"],0,",","."); ?>

    </td>

    <td>

        <?php echo $fila["stock"]; ?>

    </td>

    <td>

        <?php

        if($fila["estado"]=="Activo"){

            echo '<span class="estado activo">Activo</span>';

        }else{

            echo '<span class="estado inactivo">Inactivo</span>';

        }

        ?>

    </td>

    <td>

        <button

            class="btn-ver"

            data-id="<?php echo $fila["producto_id"]; ?>">

            <i class="fa-solid fa-eye"></i>

        </button>

        <button

            class="btn-editar"

            data-id="<?php echo $fila["producto_id"]; ?>">

            <i class="fa-solid fa-pen"></i>

        </button>

        <a

            href="../php/productos/eliminar.php?id=<?php echo $fila["producto_id"]; ?>"

            class="btn-eliminar"

            onclick="return confirm('¿Desea eliminar este producto?');">

            <i class="fa-solid fa-trash"></i>

        </a>

    </td>

</tr>

<?php

    }

}else{

?>

<tr>

    <td colspan="8">

        No hay productos registrados.

    </td>

</tr>

<?php

}

$conn->close();

?>
document.addEventListener("DOMContentLoaded", function () {

    /*=====================================
            VARIABLES
    =====================================*/

    const modal = document.getElementById("modalProducto");
    const modalVer = document.getElementById("modalVerProducto");

    const formulario = document.getElementById("formProducto");

    const btnNuevo = document.querySelector(".btn-nuevo");

    const btnCancelar = document.querySelector(".btn-cancelar");

    const btnCerrar = document.querySelector("#modalProducto .cerrar-modal");

    /*=====================================
            NUEVO PRODUCTO
    =====================================*/

    if(btnNuevo){

        btnNuevo.addEventListener("click",function(){

            formulario.reset();

            document.getElementById("producto_id").value="";

            document.getElementById("tituloModal").innerHTML=
            '<i class="fa-solid fa-box"></i> Nuevo Producto';

            document.getElementById("textoBoton").textContent=
            "Guardar Producto";

            formulario.action="../php/productos/guardar.php";

            document.getElementById("previewImagen").style.display="none";

            modal.style.display="flex";

        });

    }

    /*=====================================
            CERRAR MODAL
    =====================================*/

    if(btnCerrar){

        btnCerrar.addEventListener("click",function(){

            modal.style.display="none";

        });

    }

    if(btnCancelar){

        btnCancelar.addEventListener("click",function(e){

            e.preventDefault();

            modal.style.display="none";

        });

    }

    window.addEventListener("click",function(e){

        if(e.target===modal){

            modal.style.display="none";

        }

        if(e.target===modalVer){

            modalVer.style.display="none";

        }

    });

    /*=====================================
            EDITAR PRODUCTO
    =====================================*/

    document.querySelectorAll(".btn-editar").forEach(function(btn){

        btn.addEventListener("click",function(){

            let id=this.dataset.id;

            fetch("../php/productos/obtener.php?id="+id)

            .then(response=>response.json())

            .then(data=>{

                document.getElementById("producto_id").value=data.producto_id;

                document.getElementById("codigoProducto").value=data.codigo;

                document.getElementById("nombreProducto").value=data.nombre;

                document.getElementById("descripcionProducto").value=data.descripcion;

                document.getElementById("precioCompra").value=data.precio_compra;

                document.getElementById("precioVenta").value=data.precio_venta;

                document.getElementById("stockProducto").value=data.stock;

                document.getElementById("stockMinimo").value=data.stock_minimo;

                document.getElementById("categoriaProducto").value=data.categoria_id;

                document.getElementById("proveedorProducto").value=data.proveedor_id;

                document.getElementById("estadoProducto").value=data.estado;

                document.getElementById("tituloModal").innerHTML=
                '<i class="fa-solid fa-pen"></i> Editar Producto';

                document.getElementById("textoBoton").textContent=
                "Actualizar Producto";

                formulario.action="../php/productos/actualizar.php";
                                if(data.imagen!=""){

                    document.getElementById("imgPreview").src =
                    "../img/productos/"+data.imagen;

                    document.getElementById("previewImagen").style.display =
                    "block";

                }else{

                    document.getElementById("previewImagen").style.display =
                    "none";

                }

                modal.style.display="flex";

            })

            .catch(error=>{

                console.log(error);

                alert("Error al obtener el producto.");

            });

        });

    });

    /*=====================================
            VER PRODUCTO
    =====================================*/

    document.querySelectorAll(".btn-ver").forEach(function(btn){

        btn.addEventListener("click",function(){

            let id=this.dataset.id;

            fetch("../php/productos/obtener.php?id="+id)

            .then(response=>response.json())

            .then(data=>{

                document.getElementById("verCodigo").textContent =
                data.codigo;

                document.getElementById("verNombre").textContent =
                data.nombre;

                document.getElementById("verCategoria").textContent =
                data.categoria;

                document.getElementById("verProveedor").textContent =
                data.proveedor;

                document.getElementById("verCompra").textContent =
                data.precio_compra;

                document.getElementById("verVenta").textContent =
                data.precio_venta;

                document.getElementById("verStock").textContent =
                data.stock;

                document.getElementById("verStockMinimo").textContent =
                data.stock_minimo;

                document.getElementById("verEstado").textContent =
                data.estado;

                document.getElementById("verDescripcion").textContent =
                data.descripcion;

                if(data.imagen!=""){

                    document.getElementById("verImagen").src =
                    "../img/productos/"+data.imagen;

                }else{

                    document.getElementById("verImagen").src =
                    "../img/productos/no-image.png";

                }

                modalVer.style.display="flex";

            });

        });

    });

    /*=====================================
            CERRAR MODAL VER
    =====================================*/

    const cerrarVer = document.getElementById("cerrarVer");

    if(cerrarVer){

        cerrarVer.addEventListener("click",function(){

            modalVer.style.display="none";

        });

    }

    /*=====================================
            PREVISUALIZAR IMAGEN
    =====================================*/

    const imagen = document.getElementById("imagenProducto");

    if(imagen){

        imagen.addEventListener("change",function(e){

            if(e.target.files.length>0){

                let reader = new FileReader();

                reader.onload=function(event){

                    document.getElementById("imgPreview").src =
                    event.target.result;

                    document.getElementById("previewImagen").style.display =
                    "block";

                }

                reader.readAsDataURL(e.target.files[0]);

            }

        });

    }

    /*=====================================
            BUSCADOR
    =====================================*/

    const buscador = document.querySelector(".buscar input");

    if(buscador){

        buscador.addEventListener("keyup",function(){

            let texto=this.value.toLowerCase();

            document.querySelectorAll(".tabla-productos tbody tr").forEach(function(fila){

                fila.style.display = fila.innerText.toLowerCase().includes(texto)
                ? ""
                : "none";

            });

        });

    }

});
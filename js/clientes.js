/*=====================================
        FERROMINER'S
        CLIENTES.JS
======================================*/

document.addEventListener("DOMContentLoaded", function () {

    iniciarMenuPerfil();

    iniciarMenuMovil();

    iniciarAnimaciones();

    iniciarBuscador();

    botonSubir();

});

/*=====================================
        MENÚ PERFIL
======================================*/

function iniciarMenuPerfil(){

    const boton = document.querySelector(".btn-perfil");

    const menu = document.querySelector(".menu-perfil");

    if(!boton || !menu){

        return;

    }

    boton.addEventListener("click",function(e){

        e.stopPropagation();

        menu.classList.toggle("activo");

    });

    document.addEventListener("click",function(e){

        if(!menu.contains(e.target)){

            menu.classList.remove("activo");

        }

    });

}

/*=====================================
        MENÚ RESPONSIVE
======================================*/

function iniciarMenuMovil(){

    const boton = document.querySelector(".btn-menu-movil");

    const menu = document.querySelector(".menu-responsive");

    if(!boton || !menu){

        return;

    }

    boton.addEventListener("click",function(){

        menu.classList.toggle("activo");

    });

}

/*=====================================
        BUSCADOR
======================================*/

function iniciarBuscador(){

    const buscador = document.querySelector(".buscador");

    if(!buscador){

        return;

    }

    buscador.addEventListener("submit",function(e){

        e.preventDefault();

        const texto = buscador.querySelector("input").value.trim();

        if(texto===""){

            alert("Escribe un producto para buscar.");

            return;

        }

        window.location.href =
        "productos.php?buscar=" +
        encodeURIComponent(texto);

    });

}
/*=====================================
        ANIMACIONES
======================================*/

function iniciarAnimaciones(){

    const elementos = document.querySelectorAll(

        ".card-resumen," +
        ".accion," +
        ".producto-card," +
        ".categoria," +
        ".promo," +
        ".tips-contenido"

    );

    if(elementos.length===0){

        return;

    }

    const observador = new IntersectionObserver(function(entradas){

        entradas.forEach(function(entrada){

            if(entrada.isIntersecting){

                entrada.target.classList.add("mostrar");

            }

        });

    },{

        threshold:0.15

    });

    elementos.forEach(function(elemento){

        elemento.classList.add("oculto");

        observador.observe(elemento);

    });

}

/*=====================================
        BOTÓN SUBIR
======================================*/

function botonSubir(){

    let boton = document.querySelector(".btn-subir");

    if(!boton){

        boton = document.createElement("button");

        boton.className = "btn-subir";

        boton.innerHTML =

            '<i class="fa-solid fa-arrow-up"></i>';

        document.body.appendChild(boton);

    }

    window.addEventListener("scroll",function(){

        if(window.scrollY>400){

            boton.classList.add("visible");

        }else{

            boton.classList.remove("visible");

        }

    });

    boton.addEventListener("click",function(){

        window.scrollTo({

            top:0,

            behavior:"smooth"

        });

    });

}

/*=====================================
        EFECTO HOVER PRODUCTOS
======================================*/

const productos = document.querySelectorAll(".producto-card");

productos.forEach(function(producto){

    producto.addEventListener("mouseenter",function(){

        producto.style.transform="translateY(-10px)";

    });

    producto.addEventListener("mouseleave",function(){

        producto.style.transform="translateY(0)";

    });

});
/*=====================================
        CONTADOR CARRITO
======================================*/

function actualizarContadorCarrito(cantidad){

    const contador = document.querySelector(".contador");

    if(!contador){

        return;

    }

    contador.textContent = cantidad;

}

/*=====================================
        NOTIFICACIONES
======================================*/

function mostrarNotificacion(mensaje,tipo="success"){

    const notificacion = document.createElement("div");

    notificacion.className = "notificacion " + tipo;

    notificacion.innerHTML = `

        <i class="fa-solid fa-circle-check"></i>

        <span>${mensaje}</span>

    `;

    document.body.appendChild(notificacion);

    setTimeout(function(){

        notificacion.classList.add("mostrar");

    },100);

    setTimeout(function(){

        notificacion.classList.remove("mostrar");

        setTimeout(function(){

            notificacion.remove();

        },300);

    },3000);

}

/*=====================================
        FAVORITOS
======================================*/

document.querySelectorAll(".btn-favorito").forEach(function(boton){

    boton.addEventListener("click",function(){

        boton.classList.toggle("activo");

        if(boton.classList.contains("activo")){

            mostrarNotificacion(
                "Producto agregado a favoritos"
            );

        }else{

            mostrarNotificacion(
                "Producto eliminado de favoritos",
                "info"
            );

        }

    });

});

/*=====================================
        CARRITO
======================================*/

document.querySelectorAll(".btn-carrito").forEach(function(boton){

    boton.addEventListener("click",function(){

        mostrarNotificacion(

            "Producto agregado al carrito"

        );

    });

});

/*=====================================
        MENSAJE BIENVENIDA
======================================*/

window.addEventListener("load",function(){

    console.log(

        "Bienvenido al Panel de Cliente FERROMINER'S"

    );

});

/*=====================================
        FUNCIONES GLOBALES
======================================*/

window.actualizarContadorCarrito = actualizarContadorCarrito;

window.mostrarNotificacion = mostrarNotificacion;
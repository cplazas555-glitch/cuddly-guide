/*=====================================
        FERROMINER'S ADMIN
======================================*/

document.addEventListener("DOMContentLoaded", () => {

    /*=====================================
            SIDEBAR
    ======================================*/

    const menuToggle = document.getElementById("menu-toggle");
    const sidebar = document.querySelector(".sidebar");

    if(menuToggle && sidebar){

        menuToggle.addEventListener("click", () => {

            sidebar.classList.toggle("activo");

        });

    }

    /*=====================================
            SUBMENÚS
    ======================================*/

    const items = document.querySelectorAll(".sidebar > ul > li");

    items.forEach(item => {

        const submenu = item.querySelector(".submenu");

        if(submenu){

            const enlace = item.querySelector("a");

            enlace.addEventListener("click",(e)=>{

                e.preventDefault();

                item.classList.toggle("abierto");

            });

        }

    });

    /*=====================================
            MENÚ PERFIL
    ======================================*/

    const perfil = document.querySelector(".perfil");
    const menuPerfil = document.querySelector(".menu-perfil");

    if(perfil && menuPerfil){

        perfil.addEventListener("click",(e)=>{

            e.stopPropagation();

            menuPerfil.classList.toggle("mostrar");

        });

        document.addEventListener("click",()=>{

            menuPerfil.classList.remove("mostrar");

        });

    }

    /*=====================================
            FECHA AUTOMÁTICA
    ======================================*/

    const fecha = document.getElementById("fechaActual");

    if(fecha){

        const hoy = new Date();

        fecha.innerHTML = hoy.toLocaleDateString("es-CO",{

            weekday:"long",

            day:"numeric",

            month:"long",

            year:"numeric"

        });

    }

    /*=====================================
            TARJETAS
    ======================================*/

    const cards = document.querySelectorAll(".card");

    cards.forEach((card,index)=>{

        card.style.opacity="0";

        card.style.transform="translateY(25px)";

        setTimeout(()=>{

            card.style.transition=".5s";

            card.style.opacity="1";

            card.style.transform="translateY(0)";

        },index*150);

    });

    /*=====================================
            PANEL
    ======================================*/

    const paneles=document.querySelectorAll(".panel");

    paneles.forEach((panel,index)=>{

        panel.style.opacity="0";

        panel.style.transform="translateY(25px)";

        setTimeout(()=>{

            panel.style.transition=".5s";

            panel.style.opacity="1";

            panel.style.transform="translateY(0)";

        },300+(index*180));

    });

});
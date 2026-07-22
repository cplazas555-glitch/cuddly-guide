// ==============================
// MOSTRAR Y OCULTAR CONTRASEÑA
// ==============================

const password = document.getElementById("password");
const mostrar = document.getElementById("mostrarPassword");

mostrar.addEventListener("click", () => {

    if(password.type === "password"){

        password.type = "text";

        mostrar.classList.remove("fa-eye");

        mostrar.classList.add("fa-eye-slash");

    }else{

        password.type = "password";

        mostrar.classList.remove("fa-eye-slash");

        mostrar.classList.add("fa-eye");

    }

});

// ==============================
// SLIDER AUTOMÁTICO
// ==============================

const slides = document.querySelectorAll(".slide-login");

let actual = 0;

function cambiarSlide(){

    slides[actual].classList.remove("activo");

    actual++;

    if(actual >= slides.length){

        actual = 0;

    }

    slides[actual].classList.add("activo");

}

setInterval(cambiarSlide,4000);
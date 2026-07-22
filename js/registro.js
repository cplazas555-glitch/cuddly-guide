//=====================================
// MOSTRAR / OCULTAR CONTRASEÑA
//=====================================

const password = document.getElementById("password");
const confirmar = document.getElementById("confirmarPassword");

const mostrarPassword = document.getElementById("mostrarPassword");
const mostrarConfirmar = document.getElementById("mostrarConfirmar");

mostrarPassword.addEventListener("click", () => {

    if(password.type === "password"){

        password.type = "text";
        mostrarPassword.classList.replace("fa-eye","fa-eye-slash");

    }else{

        password.type = "password";
        mostrarPassword.classList.replace("fa-eye-slash","fa-eye");

    }

});

mostrarConfirmar.addEventListener("click", () => {

    if(confirmar.type === "password"){

        confirmar.type = "text";
        mostrarConfirmar.classList.replace("fa-eye","fa-eye-slash");

    }else{

        confirmar.type = "password";
        mostrarConfirmar.classList.replace("fa-eye-slash","fa-eye");

    }

});

//=====================================
// VALIDAR CONTRASEÑAS
//=====================================

const formulario = document.querySelector("form");

formulario.addEventListener("submit", function(e){

    if(password.value !== confirmar.value){

        e.preventDefault();

        alert("Las contraseñas no coinciden.");

        confirmar.focus();

        return;

    }

    if(password.value.length < 8){

        e.preventDefault();

        alert("La contraseña debe tener al menos 8 caracteres.");

        password.focus();

        return;

    }

});

//=====================================
// VALIDAR SOLO NÚMEROS EN TELÉFONO
//=====================================

const telefono = document.querySelector("input[name='telefono']");

telefono.addEventListener("input", function(){

    this.value = this.value.replace(/[^0-9]/g,'');

});

//=====================================
// VALIDAR SOLO NÚMEROS EN DOCUMENTO
//=====================================

const documento = document.querySelector("input[name='documento']");

documento.addEventListener("input", function(){

    this.value = this.value.replace(/[^0-9]/g,'');

});
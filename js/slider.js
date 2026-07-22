const slides = document.querySelectorAll(".slide");

let actual = 0;

function cambiarSlide(){

    slides[actual].classList.remove("active");

    actual++;

    if(actual >= slides.length){

        actual = 0;

    }

    slides[actual].classList.add("active");

}

setInterval(cambiarSlide,5000);
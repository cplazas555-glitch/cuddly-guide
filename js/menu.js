// Cambia el color del menú al hacer scroll

window.addEventListener("scroll", function () {

    const header = document.querySelector("header");

    if (window.scrollY > 80) {
        header.style.background = "#111";
        header.style.transition = "0.4s";
        header.style.boxShadow = "0 5px 20px rgba(0,0,0,.4)";
    } else {
        header.style.background = "rgba(0,0,0,.65)";
        header.style.boxShadow = "none";
    }

});


// Resaltar el menú según la sección

const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll("nav a");

window.addEventListener("scroll", () => {

    let current = "";

    sections.forEach(section => {

        const sectionTop = section.offsetTop - 150;
        const sectionHeight = section.clientHeight;

        if (pageYOffset >= sectionTop) {
            current = section.getAttribute("id");
        }

    });

    navLinks.forEach(link => {

        link.classList.remove("activo");

        if (link.getAttribute("href") === "#" + current) {
            link.classList.add("activo");
        }

    });

});
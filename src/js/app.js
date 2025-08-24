const boton_menu_mobile = document.querySelector("#mobile_menu");
const boton_cerrar_menu = document.querySelector("#cerrar_menu");
const aside = document.querySelector(".aside");

if (boton_menu_mobile) {
    boton_menu_mobile.addEventListener("click", function() {
        aside.classList.add("mostrar");
    });
}

if (boton_cerrar_menu) {
    boton_cerrar_menu.addEventListener("click", function() {
        aside.classList.add("ocultar");

        setTimeout(function(){
            aside.classList.remove("mostrar");
            aside.classList.remove("ocultar");
        }, 500);
    });
}

//Elimina la clase mostrar en tamaño de tablet y mayores
window.addEventListener("resize", function() {
    const ancho_pantalla = document.body.clientWidth;
    if (ancho_pantalla >= 768) {
        aside.classList.remove("mostrar");
    }
});
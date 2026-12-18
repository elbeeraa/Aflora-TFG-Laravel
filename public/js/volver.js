/* Cierra el panel abierto y vuelve a mostrar el menú lateral. */
document.addEventListener("DOMContentLoaded", () => {
    const menu = document.querySelector(".menu-lateral");

    document.querySelectorAll(".boton-volver").forEach((boton) => {
        boton.addEventListener("click", () => {
            const panel = boton.closest(
                ".contenedor-tienda, .contenedor-inventario, .contenedor-perfil"
            );

            if (panel) panel.classList.add("oculto");
            if (menu) menu.classList.remove("oculto");
        });
    });
});

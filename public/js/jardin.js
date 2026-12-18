/* Navegación visual entre paneles. Por ahora los datos siguen siendo estáticos. */
document.addEventListener("DOMContentLoaded", () => {
    const menu = document.querySelector(".menu-lateral");

    const conectarApertura = (idBoton, selectorPanel) => {
        const boton = document.getElementById(idBoton);
        const panel = document.querySelector(selectorPanel);

        if (!boton || !panel || !menu) return;

        boton.addEventListener("click", () => {
            panel.classList.remove("oculto");
            menu.classList.add("oculto");
        });
    };

    conectarApertura("botonAbrirTienda", ".contenedor-tienda");
    conectarApertura("botonAbrirInventario", ".contenedor-inventario");
    conectarApertura("botonAbrirPerfil", ".contenedor-perfil");

    // El botón de Ajustes se deja como elemento visual hasta diseñar esa ventana.
});

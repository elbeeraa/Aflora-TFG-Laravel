<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aflora</title>
    <link rel="stylesheet" href="{{ asset('css/reset_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mediaquery.css') }}">

</head>

<body>
    <div class="app">

        <!-- ESCENARIO PRINCIPAL JARDIN -->
        <main class="escenario">
            <div class="parcelas">

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/tulipan.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/mediano.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/peque.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/fresas.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/girasol.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/zanahoria.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/marchita.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="planta" src="{{ asset('assets/imgs/plantas/lavanda.png') }}" alt="">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

                <div class="parcela">
                    <img class="seleccionar" src="{{ asset('assets/imgs/jardin/seleccionar.png') }}" alt="">
                </div>

            </div>
        </main>


        <!-- BARRA SUPERIOR -->
        <header class="barra-superior">

            <div class="contenedor-barra-izq">
                <img class="nav-foto-perfil" src="{{ asset('assets/imgs/perfil/perfil2.png') }}" alt="">

                <div class="nav-contenedor-perfil">
                    <p>Elvira</p>

                    <div class="contenedor-exp">
                        <p>Nivel 5</p>

                        <div class="barra-exp">
                            <div class="total-exp"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contenedor-barra-der">

                <div class="dinero-perfil">
                    <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                    <p>500</p>
                </div>

                <button class="boton-logout" type="button"></button>

            </div>
        </header>


        <!-- MENU LATERAL -->
        <div class="menu-lateral">

            <nav class="botones-laterales">

                <button type="button" class="boton" id="botonAbrirPerfil">
                    <img src="{{ asset('assets/imgs/iconos/perfil.PNG') }}" alt="">
                    <p>Perfil</p>
                </button>

                <button type="button" id="botonAbrirTienda" class="boton">
                    <img src="{{ asset('assets/imgs/iconos/tienda.png') }}" alt="">
                    <p>Tienda</p>
                </button>

                <button type="button" class="boton" id="botonAbrirInventario">
                    <img src="{{ asset('assets/imgs/iconos/inventario.png') }}" alt="">
                    <p>Inventario</p>
                </button>

                <button type="button" class="boton" id="botonAbrirAjustes">
                    <img src="{{ asset('assets/imgs/iconos/ajustes.png') }}" alt="">
                    <p>Ajustes</p>
                </button>

            </nav>

        </div>


        <!-- TIENDA -->
        <div class="contenedor-tienda oculto">

            <div class="nombre-tienda">
                <p>Tienda</p>
            </div>

            <button class="boton-volver boton">Volver</button>

            <div class="dinero-tienda">
                <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                <p>500</p>
            </div>

            <div class="contenedor-productos">

                <div class="producto">
                    <p>Fresa</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasFresa.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

                <div class="producto">
                    <p>Tulipan</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasTuli.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

                <div class="producto">
                    <p>Girasol</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasGirasol.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">

                    <div class="dinero-producto">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>120</p>
                    </div>
                </div>

            </div>
        </div>


        <!-- INVENTARIO -->
        <div class="contenedor-inventario oculto">

            <div class="nombre-inventario">
                <p>Inventario</p>
            </div>

            <button class="boton-volver boton">Volver</button>

            <div class="productos-inventario">

                <div class="producto">
                    <p>Fresa</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasFresa.png') }}" alt="">
                    <p>x3</p>
                </div>

                <div class="producto">
                    <p>Tulipan</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasTuli.png') }}" alt="">
                    <p>x2</p>
                </div>

                <div class="producto">
                    <p>Girasol</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasGirasol.png') }}" alt="">
                    <p>x1</p>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">
                    <p>x5</p>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">
                    <p>x3</p>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">
                    <p>x2</p>
                </div>

                <div class="producto">
                    <p>Lavanda</p>
                    <img src="{{ asset('assets/imgs/semillas/semillasLavanda.png') }}" alt="">
                    <p>x1</p>
                </div>

            </div>
        </div>


        <!-- PERFIL -->
        <div class="contenedor-perfil oculto">

            <div class="nombre-perfil">
                <p>Perfil</p>
            </div>

            <button class="boton-volver boton">Volver</button>

            <div class="contenedor-informacion-perfil">
                <img src="{{ asset('assets/imgs/perfil/perfil1.png') }}" alt="">
                <div>
                    <p>Elvira</p>
                    <p>Nivel 5</p>
                    <p>Experiencia 12/1000</p>
                </div>
            </div>

            <div class="contenedor-estadisticas-perfil">
                    <div class="estadisticas-perfil">
                        <img src="{{ asset('assets/imgs/iconos/plantar.png') }}" alt="">
                        <p>Plantas cultivadas</p>
                        <p>24</p>
                    </div>
                    <div class="estadisticas-perfil">
                        <img src="{{ asset('assets/imgs/iconos/plantar.png') }}" alt="">
                        <p>Cosechas obtenidas</p>
                        <p>18</p>
                    </div>
                    <div class="estadisticas-perfil">
                        <img src="{{ asset('assets/imgs/iconos/moneda.png') }}" alt="">
                        <p>Monedas ganadas</p>
                        <p>700</p>
                    </div>
            </div>
        </div>


        <!-- BOTONES INFERIORES -->
        <div class="botones-inferiores">

            <button type="button" class="boton">
                <img src="{{ asset('assets/imgs/iconos/regar.png') }}" alt="">
                <p>Regar</p>
            </button>

            <button type="button" class="boton">
                <img src="{{ asset('assets/imgs/iconos/plantar.png') }}" alt="">
                <p>Plantar</p>
            </button>

            <button type="button" class="boton">
                <img src="{{ asset('assets/imgs/iconos/desechar.png') }}" alt="">
                <p>Retirar</p>
            </button>

        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('js/jardin.js') }}" defer></script>
    <script src="{{ asset('js/volver.js') }}" defer></script>

</body>

</html>
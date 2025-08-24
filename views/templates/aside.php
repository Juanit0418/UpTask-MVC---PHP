<aside class="aside">
    <div class="contenedor_aside">
        <h2>UpTask</h2>

        <div class="cerrar_menu">
            <img id="cerrar_menu" src="/build/img/cerrar.svg" alt="imagen cerrar menu">
        </div>
    </div>

    <nav class="navegacion">
        <a class="<?php echo ($titulo_cabeza === " | Tablero") ? "activo" : ""; ?>" href="/tablero">Tablero</a>
        <a class="<?php echo ($titulo_cabeza === " | Crear Proyecto") ? "activo" : ""; ?>" href="/proyecto/crear">Crear Proyecto</a>
        <a class="<?php echo ($titulo_cabeza === " | Perfil") ? "activo" : ""; ?>" href="/perfil">Perfil</a>
    </nav>

    <div class="cerrar_sesion_mobile">
        <a href="/logout" class="cerrar_sesion">Cerrar Sesión</a>
    </div>
</aside>
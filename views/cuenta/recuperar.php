<div class="contenedor recuperar">

    <?php require_once __DIR__ . "/../templates/nombre_pagina.php"; ?>

    <div class="contenedor-sm">
        <p class="descripcion_pagina">Recupera tu cuenta</p>

        <?php require_once __DIR__ . "/../templates/alertas.php"; ?>

        <form class="formulario" method="POST" action="/cuenta/recuperar">
            <div class="campo">
                <label for="correo">Correo Electrónico: </label>
                <input type="email" id="correo" name="correo" placeholder="Ingresa tu correo electrónico">
            </div> <!-- campo -->

            <input type="submit" class="boton" value="Enviar instrucciones">
        </form>

        <div class="acciones">
            <a href="/">¿Ya tienes cuenta? Inicia Sesión</a>
            <a href="/cuenta/crear">¿No tienes cuenta? Crea una</a>
        </div>
    </div> <!-- contenedor sm -->
</div> <!-- contenedor -->
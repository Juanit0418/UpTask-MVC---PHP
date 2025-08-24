<div class="contenedor login">

<?php require_once __DIR__ . "/../templates/nombre_pagina.php"; ?>

    <div class="contenedor-sm">
        <p class="descripcion_pagina">Iniciar Sesión</p>

        <?php require_once __DIR__ . "/../templates/alertas.php"; ?>

        <form class="formulario" method="POST" action="/">
            <div class="campo">
                <label for="correo">Correo Electrónico: </label>
                <input type="email" id="correo" name="correo" placeholder="Ingresa tu correo electrónico">
            </div> <!-- campo -->

            <div class="campo">
                <label for="password">Contraseña: </label>
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña">
            </div> <!-- campo -->

            <input type="submit" class="boton" value="Iniciar Sesión">
        </form>

        <div class="acciones">
            <a href="/cuenta/crear">¿No tienes cuenta? Crea una</a>
            <a href="/cuenta/recuperar">¿Olvidaste tu contraseña?</a>
        </div>
    </div> <!-- contenedor sm -->
</div> <!-- contenedor -->
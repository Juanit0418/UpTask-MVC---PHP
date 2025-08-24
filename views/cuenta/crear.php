<div class="contenedor crear">

    <?php require_once __DIR__ . "/../templates/nombre_pagina.php"; ?>

    <div class="contenedor-sm">
        <p class="descripcion_pagina">Crear Cuenta</p>

        <?php require_once __DIR__ . "/../templates/alertas.php"; ?>

        <form class="formulario" method="POST" action="/cuenta/crear">
            <div class="campo">
                <label for="nombre">Nombre: </label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre" value="<?php echo $usuario->nombre; ?>">
            </div> <!-- campo -->

            <div class="campo">
                <label for="apellido">Apellido: </label>
                <input type="text" id="apellido" name="apellido" placeholder="Ingresa tu apellido" value="<?php echo $usuario->apellido; ?>">
            </div> <!-- campo -->
            
            <div class="campo">
                <label for="correo">Correo Electrónico: </label>
                <input type="email" id="correo" name="correo" placeholder="Ingresa tu correo electrónico" value="<?php echo $usuario->correo; ?>">
            </div> <!-- campo -->

            <div class="campo">
                <label for="password">Contraseña: </label>
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña">
            </div> <!-- campo -->

            <div class="campo">
                <label for="repetir_password">Repetir Contraseña: </label>
                <input type="password" id="repetir_password" name="repetir_password" placeholder="Repite tu contraseña">
            </div> <!-- campo -->

            <input type="submit" class="boton" value="Crear Cuenta">
        </form>

        <div class="acciones">
            <a href="/cuenta/recuperar">¿Olvidaste tu contraseña?</a>
            <a href="/">¿Ya tienes cuenta? Inicia Sesión</a>
        </div>
    </div> <!-- contenedor sm -->
</div> <!-- contenedor -->
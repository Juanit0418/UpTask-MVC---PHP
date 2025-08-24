<div class="contenedor password">

    <?php require_once __DIR__ . "/../templates/nombre_pagina.php"; ?>

    <div class="contenedor-sm">
        <p class="descripcion_pagina">Reestablece tu contraseña</p>

        <?php require_once __DIR__ . "/../templates/alertas.php"; ?>

        <?php
        if($mostrar){ ?>
            <form class="formulario" method="POST">
                <div class="campo">
                    <label for="password">Contraseña: </label>
                    <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña">
                </div> <!-- campo -->
    
                <input type="submit" class="boton" value="Reestablecer Contraseña">
            </form>
        <?php };
        ?>

        <div class="acciones">
            <a href="/">¿Ya tienes cuenta? Inicia Sesión</a>
        </div>
    </div> <!-- contenedor sm -->
</div> <!-- contenedor -->
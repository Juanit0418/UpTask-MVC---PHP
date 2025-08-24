<?php include_once __DIR__ . "/header.php" ?>

<div class="contenedor-sm">
    <?php include_once __DIR__ . "/../templates/alertas.php"; ?>

    <form class="formulario" method="POST" action="/perfil">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario->nombre); ?>" placeholder="Ingresa tu nombre">
        </div>

        <div class="campo">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($usuario->apellido); ?>" placeholder="Ingresa tu apellido">
        </div>

        <div class="campo">
            <label for="correo">Correo Electrónico</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario->correo); ?>" placeholder="Ingresa tu correo electrónico">
        </div>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Dejar en blanco si no desea cambiarla">
        </div>

        <input type="submit" class="boton boton-verde" value="Guardar Cambios">
    </form>
</div>

<?php include_once __DIR__ . "/footer.php" ?>
<?php include_once __DIR__ . "/header.php" ?>

<div class="contenedor-sm">
    <?php include_once __DIR__ . "/../templates/alertas.php" ?>

    <form class="formulario" method="POST" action="/proyecto/editar?nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey=<?php echo s($proyecto->url); ?>">
        <?php include_once __DIR__ . "/formulario.php"; ?>
        <input type="submit" value="Guardar Cambios">
    </form>
</div>

<?php include_once __DIR__ . "/footer.php" ?>
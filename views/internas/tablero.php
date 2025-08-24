<?php include_once __DIR__ . "/header.php" ?>

<?php if(count($proyectos) === 0){ ?>
    <p class="no_listado">No hay proyectos aún, <a href="/proyecto/crear">crear uno</a>.</p>
<?php } else { ?>
    <ul class="listado_proyectos">
        <?php foreach($proyectos as $proyecto){ ?>
            <li class="proyecto">
                <a href="/proyecto?nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey=<?php echo $proyecto->url; ?>"><?php echo $proyecto->proyecto; ?></a>

                <div class="acciones">
                    <a href="/proyecto/editar?nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey=<?php echo $proyecto->url; ?>" class="boton boton-amarillo">Editar</a>
                    <form method="POST" action="/proyecto/eliminar">
                        <input type="hidden" name="id" value="<?php echo $proyecto->id; ?>">
                        <input type="submit" class="boton boton-rojo" value="Eliminar">
                    </form>
                </div> <!-- acciones -->
            </li>
        <?php }?>
    </ul>
<?php } ?>

<?php include_once __DIR__ . "/footer.php" ?>
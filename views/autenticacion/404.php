<div class="contenedor pagina_404">

    <?php require_once __DIR__ . "/../templates/nombre_pagina.php"; ?>

    <h2 class="descripcion_pagina">¡Error 404!</h2>
    <p class="descripcion_pagina">Página no encontrada.</p>
    <?php if(empty($_SESSION)){; ?>
    <p class="descripcion_pagina">Inicia sesión por favor.</p>
    <div class="contenedor-sm">
        <div class="acciones">
            <a href="/">Iniciar Sesión</a>
        </div>
    </div> <!-- contenedor sm -->
    <?php } ?>
</div> <!-- contenedor -->
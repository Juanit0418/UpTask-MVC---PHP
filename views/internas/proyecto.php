<?php include_once __DIR__ . "/header.php" ?>
<div class="contenedor-sm">
    <div class="contenedor_nueva_tarea">
        <button type="button" class="agregar_tarea" id="agregar_tarea">&#43; Nueva Tarea</button>

    </div> <!-- Contenedor_nueva_tarea -->

    <div class="filtros" id="filtros">
        <div class="filtros_inputs" id="filtros_inputs">
            <h2>Filtros: </h2>
            <div class="campo">
                <label for="todas">Todas</label>
                <input type="radio" name="filtro" id="todas" value="" checked>
            </div> <!-- Campo -->

            <div class="campo">
                <label for="pendientes">Pendientes</label>
                <input type="radio" name="filtro" id="pendientes" value="0">
            </div> <!-- Campo -->

            <div class="campo">
                <label for="en_proceso">En Proceso</label>
                <input type="radio" name="filtro" id="en_proceso" value="1">
            </div> <!-- Campo -->

            <div class="campo">
                <label for="terminadas">Terminadas</label>
                <input type="radio" name="filtro" id="terminadas" value="2">
            </div> <!-- Campo -->

            <div class="campo">
                <label for="canceladas">Canceladas</label>
                <input type="radio" name="filtro" id="canceladas" value="3">
            </div> <!-- Campo -->
        </div> <!-- filtros_inputs -->
    </div> <!-- filtros -->

    <ul class="listado_tareas" id="listado_tareas">
        
    </ul>
</div> <!-- contenedor-sm -->
<?php include_once __DIR__ . "/footer.php" ?>

<?php
$script .= '
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/build/js/tareas.js"></script>
'
?>
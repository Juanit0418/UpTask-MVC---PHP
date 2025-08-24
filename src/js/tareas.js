(function(){

  obtener_tareas();
  let tareas = [];
  let tareas_filtradas = [];
  let filtro_activo = "";


  const boton_nueva_tarea = document.querySelector("#agregar_tarea");
  boton_nueva_tarea.addEventListener("click", function(){
    mostrar_formulario();
  });

  //Filtros de busqueda
  const filtros = document.querySelectorAll("#filtros input[type='radio']");
  filtros.forEach(function(radio){
    radio.addEventListener("input", filtrar_tareas);
  });

  function filtrar_tareas(e){
    filtro_activo = e.target.value;

    if(filtro_activo !== ""){
      tareas_filtradas = tareas.filter(tarea => tarea.estado === filtro_activo);
    } else {
      tareas_filtradas = [];
    };
  mostrar_tareas();
  };


  async function obtener_tareas(){
    try {
      const id = obtener_proyecto();
      const url = `${location.origin}/api/tareas?nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey=${id}`;
      const respuesta = await fetch(url);
      const resultado = await respuesta.json();
      tareas = resultado.tareas;
      mostrar_tareas();
    } catch (error) {
      console.log("Error al obtener las tareas");
    }
  };

  function mostrar_tareas(){
    limpiar_tareas();

    let arreglo_tareas = [];
    if(filtro_activo === "") {
      arreglo_tareas = tareas;  // todas
    } else {
      arreglo_tareas = tareas_filtradas; // filtradas (puede ser vacío)
    };

    const estado_tareas = {
      0: "pendiente",
      1: "en_proceso",
      2: "terminada",
      3: "cancelada"
    };

    const contenedor_tareas = document.querySelector("#listado_tareas");
    if(arreglo_tareas.length === 0){
      const sin_tareas = document.createElement("LI");
      sin_tareas.classList.add("sin_tareas");

      sin_tareas.textContent = 
        filtro_activo === "" 
      ? "No hay tareas en este proyecto" 
      : `No hay tareas ${estado_tareas[filtro_activo].replace("_", " ") + "s"}`;

      contenedor_tareas.appendChild(sin_tareas);
      return;
    };


    arreglo_tareas.forEach(function(tarea){
      const contenedor_tarea = document.createElement("LI");
      contenedor_tarea.dataset.tareaId = tarea.id;
      contenedor_tarea.classList.add("tarea");

      const nombre_tarea = document.createElement("P");
      nombre_tarea.textContent = tarea.tarea;
      nombre_tarea.ondblclick = function(){
        mostrar_formulario(true, tarea);
      };

      opciones_div = document.createElement("DIV");
      opciones_div.classList.add("opciones");

      const boton_estado_tarea = document.createElement("BUTTON");
      boton_estado_tarea.classList.add("boton_estado");
      boton_estado_tarea.classList.add(`${estado_tareas[tarea.estado]}`);
      boton_estado_tarea.textContent = estado_tareas[tarea.estado].replace("_", " ");
      boton_estado_tarea.dataset.estadoTarea = tarea.estado;
      boton_estado_tarea.ondblclick = function(){
        cambiar_estado_tarea({...tarea});
      };

      const boton_eliminar_tarea = document.createElement("BUTTON");
      boton_eliminar_tarea.classList.add("boton_eliminar");
      boton_eliminar_tarea.dataset.idTarea = tarea.id;
      boton_eliminar_tarea.textContent = "Eliminar";
      boton_eliminar_tarea.ondblclick = function(){
        confirmar_eliminar_tarea({...tarea});
      };

      opciones_div.appendChild(boton_estado_tarea);
      opciones_div.appendChild(boton_eliminar_tarea);

      contenedor_tarea.appendChild(nombre_tarea);
      contenedor_tarea.appendChild(opciones_div);

      contenedor_tareas.appendChild(contenedor_tarea);
    });
  };

  function mostrar_formulario(editar = false, tarea = {}) {
  const modal = document.createElement("DIV");
  modal.classList.add("modal");
  modal.innerHTML = `
    <form class="formulario nueva_tarea">
      <legend>${editar ? "Editar Tarea" : "Añade una tarea"}</legend>

      <div class="campo">
        <label for="tarea">Tarea</label>
        <input 
          type="text" 
          name="tarea" 
          id="tarea" 
          placeholder="${editar ? "Edita la tarea" : "Añade una tarea"}" 
          value="${editar ? tarea.tarea : ""}">
      </div>

      <div class="acciones">
        <input type="submit" class="submit_tarea" value="${editar ? "Guardar Cambios" : "Agregar Tarea"}">
        <button type="button" class="cerrar_modal">Cancelar</button>
      </div>
    </form>
  `;

  // Animación de entrada
  setTimeout(() => {
    const formulario = modal.querySelector(".formulario");
    formulario.classList.add("animar");
  }, 0);

  // Botón cancelar
  modal.querySelector(".cerrar_modal").addEventListener("click", () => {
    const formulario = modal.querySelector(".formulario");
    formulario.classList.add("cerrar");
    setTimeout(() => modal.remove(), 500);
  });

  // Submit del formulario
  modal.querySelector(".formulario").addEventListener("submit", (e) => {
    e.preventDefault();

    const tarea_input = modal.querySelector("#tarea").value.trim();

    if (tarea_input === "") {
      mostrar_alerta("La tarea no puede ir vacía", "error", modal.querySelector(".formulario legend"));
      return;
    } else if (tarea_input.length > 60) {
      mostrar_alerta("La tarea no debe tener más de 60 caracteres", "error", modal.querySelector(".formulario legend"));
      return;
    };

    if (editar) {
      tarea.tarea = tarea_input;
      actualizar_tarea(tarea);
      const formulario = modal.querySelector(".formulario");
      formulario.classList.add("cerrar");
      setTimeout(() => modal.remove(), 500);
    } else {
      agregar_tarea(tarea_input);
    };
  });

    document.querySelector(".tablero").appendChild(modal);
  };


  function mostrar_alerta(mensaje, tipo, referencia){
    const alerta_previa = document.querySelector(".alerta");
    if(alerta_previa){
      alerta_previa.remove();
    };

    const alerta = document.createElement("DIV");
    alerta.classList.add("alerta", tipo);
    alerta.textContent = mensaje;
    referencia.appendChild(alerta);

    //Inserta la alerta en el siguiente elemento hermano
    referencia.parentElement.insertBefore(alerta, referencia.nextElementSibling);

    setTimeout(function(){
      alerta.remove();
    }, 5000);
  };

  //Consultar el Servidor para añadir una nueva tarea al proyecto actual
  async function agregar_tarea(tarea){
    limpiar_tareas();

    //Construir la peticion
    const datos = new FormData();
    datos.append("tarea", tarea);
    datos.append("proyecto_id", obtener_proyecto());

    try {
      const url = `${location.origin}/api/tarea`;
      const respuesta = await fetch(url, {
        method: "POST",
        body: datos
      });
      const resultado = await respuesta.json();
      mostrar_alerta(resultado.mensaje, resultado.tipo, document.querySelector(".formulario legend"));

      if(resultado.tipo === "exito"){
        const modal = document.querySelector(".modal");
        setTimeout(function(){
          modal.remove();
        }, 2000);

        //Agregar el objeto de tarea al global de tareas
        const tarea_objeto = {
          id: String(resultado.id),
          tarea: tarea,
          estado: "0",
          proyecto_id: resultado.proyecto_id
        };
        tareas = [...tareas, tarea_objeto];
        mostrar_tareas();
      };
    } catch (error) {
      window.location.href = "/404";
    }
  }

  function cambiar_estado_tarea(tarea){
    const nuevo_estado = parseInt(tarea.estado) + 1;
    if(nuevo_estado > 3){
      tarea.estado = "0";
    } else {
      tarea.estado = String(nuevo_estado);
    }
    actualizar_tarea(tarea);
  };

  async function actualizar_tarea(tarea_objeto){
    const {estado, id, tarea, proyecto_id} = tarea_objeto;
    const datos = new FormData();
    datos.append("id", id);
    datos.append("tarea", tarea);
    datos.append("estado", estado);
    datos.append("proyecto_id", obtener_proyecto());

    try {
      const url = `${location.origin}/api/tarea/actualizar`;
      const respuesta = await fetch(url, {
        method: "POST",
        body: datos
      });

      const resultado = await respuesta.json();
      if(resultado.respuesta.tipo === "exito"){
        Swal.fire(
          "Actualizado",
          resultado.respuesta.mensaje,
          "success"
        );
        tareas = tareas.map(function(tarea_memoria){
          if(tarea_memoria.id === id){
            tarea_memoria.estado = estado;
          };
          return tarea_memoria;
        });
        mostrar_tareas();
      };
      } catch (error) {
      console.log("Error al actualizar la tarea");
    }
  };

  function confirmar_eliminar_tarea(tarea_objeto){
    Swal.fire({
      title: "¿Eliminar Tarea?",
      showCancelButton: true,
      confirmButtonText: "Si",
      cancelButtonText: `No`
    }).then((result) => {
  /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        eliminar_tarea(tarea_objeto);
      }
    });
  };

  async function eliminar_tarea(tarea_objeto){
    const {estado, id, tarea} = tarea_objeto;
    const datos = new FormData();
    datos.append("id", id);
    datos.append("tarea", tarea);
    datos.append("estado", estado);
    datos.append("proyecto_id", obtener_proyecto());

    try {
      const url = `${location.origin}/api/tarea/eliminar`;
      const respuesta = await fetch(url, {
        method: "POST",
        body: datos
      });
      const resultado = await respuesta.json();
      if(resultado.resultado === true){
        mostrar_alerta(resultado.mensaje, resultado.tipo, document.querySelector(".contenedor_nueva_tarea"));
        tareas = tareas.filter(function(tarea_memoria){
          return tarea_memoria.id !== id;
        });
        mostrar_tareas();
      };
    } catch (error) {
      
    }
  };

  function obtener_proyecto(){
    const proyecto_params = new URLSearchParams(window.location.search);
    const proyecto_objeto = Object.fromEntries(proyecto_params.entries());
    return proyecto_objeto.nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey;
  }

  function limpiar_tareas(){
    const listado_tareas = document.querySelector("#listado_tareas");
    while(listado_tareas.firstChild){
      listado_tareas.removeChild(listado_tareas.firstChild);
    };
  };
})();
<?php
namespace Model;

class Tarea extends ActiveRecord {
    protected static $tabla = "tareas";
    protected static $columnasDB = ["id", "tarea", "estado", "proyecto_id"];

    public $id;
    public $tarea;
    public $estado;
    public $proyecto_id;

    public function __construct($arreglo = []){
    $this->id = $arreglo["id"] ?? null;
    $this->tarea = $arreglo["tarea"] ?? "";
    $this->estado = $arreglo["estado"] ?? 0;
    $this->proyecto_id = $arreglo["proyecto_id"] ?? "";
    }
}
?>
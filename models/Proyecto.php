<?php
namespace Model;

class Proyecto extends ActiveRecord {
    protected static $tabla = "proyectos";
    protected static $columnasDB = ["id", "proyecto", "url", "usuario_id"];

    public $id;
    public $proyecto;
    public $url;
    public $usuario_id;

    public function __construct($arreglo = []){
        $this->id = $arreglo["id"] ?? null;
        $this->proyecto = $arreglo["proyecto"] ?? "";
        $this->url = $arreglo["url"] ?? "";
        $this->usuario_id = $arreglo["usuario_id"] ?? "";
    }

    public function validar_proyecto(){
        if(!$this->proyecto){
            self::$alertas["error"][] = "El proyecto debe tener un nombre";
        };

        if(strlen($this->proyecto)  > 60){
            self::$alertas["error"][] = "La longitud del nombre debe ser de hasta 60 caracteres";
        };
        return self::$alertas;
    }
}
?>
<?php
namespace Controllers;

use Model\Proyecto;
use Model\Tarea;

class TareaController {
    public static function index(){
        autenticado();
        $proyecto_id = $_GET["nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey"];

        if(!$proyecto_id) {
            header("Location: /tablero");
            return;
        }

        $proyecto = Proyecto::where("url", $proyecto_id);
        if(!$proyecto || $proyecto->usuario_id !== $_SESSION["id"]){
            header("Location: /404");
            return;
        };

        $tareas = Tarea::belongsTo("proyecto_id", $proyecto->id);
        echo json_encode(["tareas" => $tareas]);
    }

    public static function crear(){
        autenticado();
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $proyecto_id = $_POST["proyecto_id"];
            $proyecto = Proyecto::where("url", $proyecto_id);
            if(!$proyecto || $proyecto->usuario_id !== $_SESSION["id"]){
                $respuesta = [
                    "tipo" => "error",
                    "mensaje" => "La tarea no se agregó"
                ];
                echo json_encode($respuesta);
                return;
            };

            $tarea = new Tarea($_POST);
            $tarea->proyecto_id = $proyecto->id;
            $resultado = $tarea->guardar();
            $respuesta = [
                    "tipo" => "exito",
                    "id" => $resultado["id"],
                    "mensaje" => "Tarea agregada con exito",
                    "proyecto_id" => $proyecto->id
            ];
            echo json_encode($respuesta);
        };
    }

    public static function actualizar(){
        autenticado();
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $proyecto = Proyecto::where("url", $_POST["proyecto_id"]);

            if(!$proyecto || $proyecto->usuario_id !== $_SESSION["id"]){
                $respuesta = [
                    "tipo" => "error",
                    "mensaje" => "La tarea no se actualizó"
                ];
                echo json_encode($respuesta);
                return;
            };

            $tarea = new Tarea($_POST);
            $tarea->proyecto_id = $proyecto->id;
            $resultado = $tarea->guardar();
            if($resultado){
                $respuesta = [
                    "tipo" => "exito",
                    "id" => $tarea->id,
                    "mensaje" => "Tarea actualizada con exito",
                    "proyecto_id" => $proyecto->id
                ];
                echo json_encode(["respuesta" => $respuesta]);
            };
        };
    }

    public static function eliminar(){
        autenticado();
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $proyecto = Proyecto::where("url", $_POST["proyecto_id"]);

            if(!$proyecto || $proyecto->usuario_id !== $_SESSION["id"]){
                $respuesta = [
                    "tipo" => "error",
                    "mensaje" => "La tarea no se actualizó"
                ];
                echo json_encode($respuesta);
                return;
            };

            $tarea = new Tarea($_POST);
            $resultado = $tarea->eliminar();
            $resultado = [
                "resultado" => $resultado,
                "mensaje" => "Tarea eliminada",
                "tipo" => "exito"
            ];
            echo json_encode($resultado);
        };
    }
}
?>
<?php
namespace Controllers;

use Model\Proyecto;
use Model\Usuario;
use MVC\Router;

class InternasController{
    public static function tablero(Router $router){
        autenticado();
        $id = $_SESSION["id"];

        $proyectos = Proyecto::belongsTo("usuario_id", $id);

        $router->vista("internas/tablero", [
            "titulo_cabeza" => " | Tablero",
            "titulo" => "Proyectos",
            "proyectos" => $proyectos
        ]);
    }

    public static function crear(Router $router){
        autenticado();
        $alertas = [];

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $proyecto = new Proyecto($_POST);
            $alertas = $proyecto->validar_proyecto();

            if(empty($alertas)){
                $proyecto->url = md5(uniqid() . $_SESSION["id"]);
                $proyecto->usuario_id = $_SESSION["id"];
                $proyecto->guardar();
                header("Location: /proyecto?nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey=" . $proyecto->url);

            };
        };
        $router->vista("internas/crear_proyecto", [
            "titulo_cabeza" => " | Crear Proyecto",
            "titulo" => "Crear Nuevo Proyecto",
            "alertas" => $alertas
        ]);
    }

    public static function editar(Router $router){
        autenticado();
        $alertas = [];

        $proyecto = new Proyecto();
        $proyecto->url = $_GET["nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey"];
        if(!$proyecto->url){
            header("Location: /tablero");
        };
        $proyecto = Proyecto::where("url", $proyecto->url);

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $proyecto->sincronizar($_POST);
            $alertas = $proyecto->validar_proyecto();

            if(empty($alertas)){
                $proyecto->guardar();
                header("Location: /proyecto?nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey=" . $proyecto->url);
            };
        };
        $router->vista("internas/editar_proyecto", [
            "titulo_cabeza" => " | Editar Proyecto",
            "titulo" => "Editar Proyecto",
            "alertas" => $alertas,
            "proyecto" => $proyecto
        ]);
    }

    public static function eliminar(){
        autenticado();

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $id = $_POST["id"];
    
            if(!$id){
                header("Location: /tablero");
            };
    
            $proyecto = Proyecto::find($id);
            if(!$proyecto || $proyecto->usuario_id !== $_SESSION["id"]){
                header("Location: /404");
            } else {
                $proyecto->eliminar();
                header("Location: /tablero");
            };
        };
    }

    public static function proyecto(Router $router){
        autenticado();

        $token = $_GET["nsxuuefefejhiobzfweshdufuirmensatzesnekfugeueey"];
        if(!$token){
            header("Location: /tablero");
        };

        $proyecto = Proyecto::where("url", $token);
        if($proyecto->usuario_id !== $_SESSION["id"]){
            header("Location: /restringido");
        };

        $router->vista("internas/proyecto", [
            "titulo_cabeza" => " | $proyecto->proyecto",
            "titulo" => $proyecto->proyecto
        ]);
    }

    public static function perfil(Router $router){
        autenticado();
        $alertas = [];
        $usuario = Usuario::find($_SESSION["id"]);
        $usuario_password = $usuario->password;

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validar_perfil();

            if(empty($alertas)){
                // Verifica si el usuario quiere cambiar la contraseña
                if(empty($usuario->password)){
                    $usuario->password = $usuario_password;
                } else {
                    $alertas = $usuario->validar_password();
                    $usuario->hashear_password();
                };

                if(empty($alertas)){
                    $existe_usuario = Usuario::where("correo", s($usuario->correo));
                    if($existe_usuario && $existe_usuario->id !== $usuario->id){
                        Usuario::setAlerta("error", "El correo electrónico está en uso en otra cuenta");
                        $alertas = $usuario->getAlertas();
                    } else {
                        $usuario->nombre = s($usuario->nombre);
                        $usuario->apellido = s($usuario->apellido);
                        $usuario->password = s($usuario->password);
                        $usuario->guardar();
    
                        Usuario::setAlerta("exito", "Guardado Correctamente");
                        $alertas = $usuario->getAlertas();
                        
                        $_SESSION["nombre"] = $usuario->nombre . " " . $usuario->apellido;
                        $_SESSION["correo"] = $usuario->correo;
                    };

                };
            };
        };

        $router->vista("internas/perfil", [
            "titulo_cabeza" => " | Perfil",
            "titulo" => "Perfil",
            "alertas" => $alertas,
            "usuario" => $usuario
        ]);
    }
}
?>
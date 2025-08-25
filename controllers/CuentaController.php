<?php
namespace Controllers;

use Clases\Correo;
use Model\Usuario;
use MVC\Router;

class CuentaController {
    static public function crear(Router $router){
        no_autenticado();
        $usuario = new Usuario;
        $alertas = [];

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validar_cuenta_nueva();

            if(empty($alertas)){
                $existe_usuario = Usuario::where("correo", $usuario->correo);
                if($existe_usuario){
                    Usuario::setAlerta("error", "El usuario ya está registrado");
                    $alertas = Usuario::getAlertas();
                } else {
                    $usuario->hashear_password();
                    $usuario->crear_token();

                    $resultado = $usuario->guardar();

                    $correo = new Correo(s($usuario->correo), s($usuario->nombre) . " " . s($usuario->apellido), s($usuario->token));
                    $correo->enviar_confirmacion();

                    if($resultado){
                        header("Location: /cuenta/confirmar");
                    };
                };
            };
        };

        $router->vista("cuenta/crear", [
            "titulo_cabeza" => " | Crear Cuenta",
            "usuario" => $usuario,
            "alertas" => $alertas
        ]);
    }

    static public function recuperar(Router $router){
        no_autenticado();
        $alertas = [];

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $usuario = new Usuario($_POST);
            $alertas = $usuario->validar_correo();

            if(empty($alertas)){
                $usuario = Usuario::where("correo", $usuario->correo);

                if(!$usuario){
                    Usuario::setAlerta("error", "Usuario no encontrado");
                    $alertas = Usuario::getAlertas();
                } else {
                    if($usuario->confirmado !== "1"){
                        Usuario::setAlerta("error", "Usuario no confirmado");
                        $alertas = Usuario::getAlertas();
                    } else {
                        //Generar un nuevo token
                        $usuario->crear_token();
                        $usuario->guardar();

                        $correo = new Correo($usuario->correo, $usuario->nombre . " " . $usuario->apellido, $usuario->token);
                        $correo->recuperar_cuenta();

                        Usuario::setAlerta("exito", "Hemos enviado las instrucciones a tu correo");
                        $alertas = Usuario::getAlertas();
                    };
                };
            };
        };

        $router->vista("cuenta/recuperar", [
            "titulo_cabeza" => " | Recuperar Cuenta",
            "alertas" => $alertas
        ]);
    }

    static public function password(Router $router){
        no_autenticado();
        $alertas = [];
        $token = s($_GET["token"]);
        $mostrar = true;

        if(!$token){
            header("Location: /");
        };

        $usuario = Usuario::where("token", $token);
        if(!$usuario){
            $mostrar = false;
            Usuario::setAlerta("error", "Token no válido");
            $alertas = Usuario::getAlertas();
        };

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validar_password();

            if(empty($alertas)){
                $usuario->hashear_password();
                $usuario->token = "";
                $resultado = $usuario->guardar();

                if(!$resultado){
                    Usuario::setAlerta("error", "Ha ocurrido un error, vuelve a intentar");
                    $alertas = Usuario::getAlertas();
                } else {
                    header("Location: /");
                };
            };
        };

        $router->vista("cuenta/password", [
            "titulo_cabeza" => " | Reestablecer Contraseña",
            "mostrar" => $mostrar,
            "alertas" => $alertas
        ]);
    }
    
    static public function confirmar(Router $router){
        no_autenticado();
        $router->vista("cuenta/confirmar", [
            "titulo_cabeza" => " | Confirmar Cuenta"
        ]);
    }

    static public function confirmacion(Router $router){
        no_autenticado();
        $token = s($_GET["token"]);

        if(!$token){
            header("Location: /restringido");
        };

        $usuario = Usuario::where("token", $token);
        
        if(empty($usuario)){
            Usuario::setAlerta("error", "Token no válido");
        } else {
            $usuario->token = "";
            $usuario->confirmado = 1;
            $usuario->guardar();
            Usuario::setAlerta("exito", "Cuenta comprobada correctamente");
        };
        $alertas = Usuario::getAlertas();

        $router->vista("cuenta/confirmacion", [
            "titulo_cabeza" => " | Confirmacion",
            "alertas" => $alertas
        ]);
    }
}
?>
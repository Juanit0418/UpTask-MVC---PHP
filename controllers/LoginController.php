<?php
namespace Controllers;

use Model\Usuario;
use MVC\Router;

class LoginController {
    public static function login(Router $router){
        no_autenticado();
        $alertas = [];

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $auth = new Usuario($_POST);
            $alertas = $auth->validar_login();

            if(empty($alertas)){
                $usuario = Usuario::where("correo", s($auth->correo));
                if(!$usuario){
                    Usuario::setAlerta("error", "Credenciales incorrectas");
                } else {
                    if($usuario->confirmado !== "1"){
                        Usuario::setAlerta("error", "Credenciales incorrectas");
                    } else {
                        if(password_verify($_POST["password"], $usuario->password)){
                            session_start();
                            $_SESSION["id"] = $usuario->id;
                            $_SESSION["nombre"] = $usuario->nombre . " " . $usuario->apellido;
                            $_SESSION["correo"] = $usuario->correo;
                            $_SESSION["login"] = true;


                            header("Location: /tablero");
                        } else {
                            Usuario::setAlerta("error", "Credenciales incorrectas");
                        };
                    };
                };
                $alertas = Usuario::getAlertas();
            };
        };

        $router->vista("autenticacion/login", [
            "titulo_cabeza" => " | Login",
            "alertas" => $alertas
        ]);
    }

    public static function logout(Router $router){
        autenticado();
        $_SESSION = [];
        header("Location: /");
    }

    public static function pagina_404(Router $router){
        session_start();

        $router->vista("autenticacion/404", [
            "titulo_cabeza" => " | Error 404"
        ]);
    }

    public static function restringido(Router $router){
        session_start();
        $_SESSION = [];

        $router->vista("autenticacion/restringido", [
            "titulo_cabeza" => " | Restringido"
        ]);
    }
}
?>
<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\CuentaController;
use Controllers\InternasController;
use Controllers\LoginController;
use Controllers\TareaController;
use MVC\Router;
$router = new Router();

//Login
$router->get("/", [LoginController::class, "login"]);
$router->post("/", [LoginController::class, "login"]);
$router->get("/logout", [LoginController::class, "logout"]);
$router->get("/404", [LoginController::class, "pagina_404"]);
$router->get("/restringido", [LoginController::class, "restringido"]);

//Cuentas
$router->get("/cuenta/crear", [CuentaController::class, "crear"]);
$router->post("/cuenta/crear", [CuentaController::class, "crear"]);
$router->get("/cuenta/recuperar", [CuentaController::class, "recuperar"]);
$router->post("/cuenta/recuperar", [CuentaController::class, "recuperar"]);
$router->get("/cuenta/recuperar/password", [CuentaController::class, "password"]);
$router->post("/cuenta/recuperar/password", [CuentaController::class, "password"]);
$router->get("/cuenta/confirmar", [CuentaController::class, "confirmar"]);
$router->get("/cuenta/confirmacion", [CuentaController::class, "confirmacion"]);

//Paginas Internas
$router->get("/tablero", [InternasController::class, "tablero"]);
$router->get("/proyecto/crear", [InternasController::class, "crear"]);
$router->post("/proyecto/crear", [InternasController::class, "crear"]);
$router->get("/proyecto/editar", [InternasController::class, "editar"]);
$router->post("/proyecto/editar", [InternasController::class, "editar"]);
$router->post("/proyecto/eliminar", [InternasController::class, "eliminar"]);
$router->get("/proyecto", [InternasController::class, "proyecto"]);
$router->get("/perfil", [InternasController::class, "perfil"]);
$router->post("/perfil", [InternasController::class, "perfil"]);

//API para las tareas
$router->get("/api/tareas", [TareaController::class, "index"]);
$router->post("/api/tarea", [TareaController::class, "crear"]);
$router->post("/api/tarea/actualizar", [TareaController::class, "actualizar"]);
$router->post("/api/tarea/eliminar", [TareaController::class, "eliminar"]);

// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();
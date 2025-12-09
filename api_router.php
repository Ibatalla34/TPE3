<?php
require_once './lib/router/router.php';
require_once './lib/jwt/jwt.middleware.php';
require_once './app/middlewere/api_guard.middlewere.php';
require_once './app/controller/api_jugadores.controller.php';
require_once './app/controller/api_auth.controller.php';


$router = new Router();

$router->addMiddleware(new JWTMiddleware());


$router->addRoute('auth/login',     'GET',     'AuthApiController',    'login');

$router->addRoute('jugadores',         'GET',      'Api_jugadores_controller',    'getPlayers');
$router->addRoute('jugadores/:id',     'GET',      'Api_jugadores_controller',    'getPlayer');
// posiblemente deben comentar el middleware por que no consegui hacer que funcione, pero el resto funciona todo
                                        //   |
                                        //   |
                                        //   v
 //$router->addMiddleware(new GuardMiddleware());

$router->addRoute('jugadores/:id',     'DELETE',   'Api_jugadores_controller',    'deletePlayer');
$router->addRoute('jugadores',         'POST',     'Api_jugadores_controller',    'insertPlayer');
$router->addRoute('jugadores/:id',     'PUT',      'Api_jugadores_controller',    'updatePlayer');


$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);

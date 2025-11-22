<?php
require_once './lib/router/router.php';

require_once './lib/jwt/jwt.middleware.php';

require_once './app/middleware/api_guard.middlewere.php';
require_once './app/controller/api_jugadores.controller.php';
require_once './app/controllers/api_auth.controller.php';


$router = new Router();

$router->addMiddleware(new JWTMiddleware());


$router->addRoute('auth/login',     'GET',     'api_auth.controller',    'login');

$router->addRoute('jugadores',         'GET',      'api_jugadores.controller',    'getPlayers');
$router->addRoute('jugadores/:id',     'GET',      'api_jugadores.controller',    'getPlayer');

$router->addMiddleware(new GuardMiddleware());

$router->addRoute('jugadores/:id',     'DELETE',   'api_jugadores.controller',    'deletePlayer');
$router->addRoute('jugadores',         'POST',     'api_jugadores.controller',    'insertPlayer');
$router->addRoute('jugadores/:id',     'PUT',      'api_jugadores.controller',    'updatePlayer');


$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);

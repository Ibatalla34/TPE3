<?php
require_once './app/models/api_jugadores.model.php';

class Api_jugadores_controller {

    private $model;

    public function __construct() {
        $this->model = new playerModel();
    }

    public function getPlayers($req, $res) {
        if (isset($req->query->equipo)) {
            $id_equipo = $req->query->equipo;
            $jugadores = $this->model->getPlayersByEquipoOrdenados($id_equipo);
        } else {
            $jugadores = $this->model->getPlayersOrdenados();
        }

        return $res->json($jugadores);
    }

    public function getPlayer($req, $res) {
        $id = $req->params->id;

        $jugador = $this->model->getJugador($id);

        if (!$jugador) {
            return $res->json("El jugador id=$id no existe", 404);
        }

        return $res->json($jugador);
    }

    public function insertPlayer($req, $res) {
        if (empty($req->body->equipo) || empty($req->body->nombre) || empty($req->body->pais)
            || empty($req->body->pieBueno) || empty($req->body->posicion)
            || empty($req->body->nacimiento)  || empty($req->body->altura)) {

            return $res->json('Faltan datos', 400);
        }

        $newJugadorId = $this->model->insertJugador(
            $req->body->equipo,
            $req->body->nombre,
            $req->body->pais,
            $req->body->pieBueno,
            $req->body->posicion,
            $req->body->nacimiento,
            $req->body->altura
        );

        if (!$newJugadorId) {
            return $res->json('Error del servidor', 500);
        }

        $newJugador = $this->model->getJugador($newJugadorId);

        return $res->json($newJugador, 201);
    }

    public function deletePlayer($req, $res) {
        $id= $req->params->id;

        $jugador = $this->model->getJugador($id);

        if (!$jugador) {
            return $res->json("El jugador id=$id no existe", 404);
        }

        $this->model->deleteJugador($id);

        return $res->json("El jugador con id=$id fue eliminado", 200);
    }

    public function updatePlayer($req, $res) {
        $id = $req->params->id;

        $jugador = $this->model->getJugador($id);

        if (!$jugador) {
            return $res->json("El jugador id=$id no existe", 404);
        }

        // Validación estilo PUT (todos los datos obligatorios)
         if (empty($req->body->equipo) || empty($req->body->nombre) || empty($req->body->pais)
            || empty($req->body->pieBueno) || empty($req->body->posicion)
            || empty($req->body->nacimiento)  || empty($req->body->altura)) {

            return $res->json('Faltan datos para hacer update', 400);
        }

       
            $equipo = $req->body->equipo;
            $nombre= $req->body->nombre;
            $pais=$req->body->pais;
            $pieBueno=$req->body->pieBueno;
            $posicion=$req->body->posicion;
           $nacimiento =$req->body->nacimiento;
           $altura =$req->body->altura;
      

        $this->model->updateJugador( $id,$equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura );

        $updatedJugador = $this->model->getJugador($id);

        return $res->json($updatedJugador, 200);
    }
}

<?php
require_once './app/models/api_jugadores.model.php';

class Api_jugadores_controller {

    private $model;

    public function __construct() {
        $this->model = new playerModel();
    }

    public function getPlayers($req, $res) {    
        $sinGoles = (isset($req->query->nogoal) && $req->query->nogoal === 'true');
        $dir =null;

        if (isset($req->query->dir)) {
            $dir = $req->query->dir;
            }

         $orderBy = false;

        if(isset($req->query->orderBy)){
            $orderBy=$req->query->orderBy;
            
            }
        $jugadores = $this->model->getPlayersOrdenados($sinGoles,$orderBy,$dir);

        return $res->json($jugadores,200);

}

    public function getPlayer($req, $res) {
        $id_jugador = $req->params->id;

        $jugador = $this->model->getJugador($id_jugador);

        if (!$jugador) {
            return $res->json("El jugador id=$id_jugador no existe", 404);
        }

        return $res->json($jugador);
    }

    public function insertPlayer($req, $res) {
        if (empty($req->body->equipo) || empty($req->body->nombre) || empty($req->body->pais)
            || empty($req->body->pieBueno) || empty($req->body->posicion)
            || empty($req->body->nacimiento)  || empty($req->body->altura) || empty($req->body->goles)) {

            return $res->json('Faltan datos', 400);
        }

        $newJugadorId = $this->model->insertJugador(
            $req->body->equipo,
            $req->body->nombre,
            $req->body->pais,
            $req->body->pieBueno,
            $req->body->posicion,
            $req->body->nacimiento,
            $req->body->altura,
             $req->body->goles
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

          
     
         if (empty($req->body->id_equipos) || empty($req->body->nombre) || empty($req->body->pais)
            || empty($req->body->pierna_buena) || empty($req->body->posicion)
            || empty($req->body->fecha_nacimiento)  || empty($req->body->altura)  || empty($req->body->goles)) {

            return $res->json('Faltan datos para hacer update', 400);
        }
           
            $id_equipo=$req->body->id_equipos;

            $team = $this->model->getEquipo($id_equipo);

                    if (!$team) {
                        return $res->json("El equipo id=$id_equipo no existe", 404);
                    }

            $equipo= $id_equipo;
            $nombre= $req->body->nombre;
            $pais=$req->body->pais;
            $pieBueno=$req->body->pierna_buena;
            $posicion=$req->body->posicion;
            $nacimiento =$req->body->fecha_nacimiento;
            $altura =$req->body->altura;
            $goles =$req->body->goles;
      

        $this->model->updateJugador( $id,$equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura,$goles );

        $updatedJugador = $this->model->getJugador($id);

        return $res->json($updatedJugador, 200);
    }
}

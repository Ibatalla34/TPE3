<?php
class playerModel {

    private $db;

    public function __construct() {
        $this->db = new PDO(
            'mysql:host=localhost;dbname=futbol;charset=utf8',
            'root',
            ''
        );
    }

    public function getPlayersOrdenados() {
        $query = $this->db->prepare('SELECT * FROM jugadores ORDER BY altura DESC');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getPlayersByEquipoOrdenados($id_equipos) {
        $query = $this->db->prepare('
            SELECT * FROM jugadores 
            WHERE id_equipos = ?
            ORDER BY altura DESC
        ');
        $query->execute([$id_equipos]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getJugador($id) {
        $query = $this->db->prepare('SELECT * FROM jugadores WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function insertJugador($equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura) {
        $query = $this->db->prepare('
            INSERT INTO jugadores (`id_equipos`, `nombre`, `pais`, `pierna_buena`, `posicion`, `fecha_nacimiento`, `altura`)
            VALUES (?, ?, ?, ?, ?, ?)
        ');

        $query->execute([$equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura]);

        return $this->db->lastInsertId();
    }

    public function deleteJugador($id) {
        $query = $this->db->prepare('DELETE FROM jugadores WHERE id= ?');
        $query->execute([$id]);
    }

    public function updateJugador($id_jugador, $nombre, $pais, $posicion, $puntaje, $fecha_nacimiento, $id_equipo) {
        $query = $this->db->prepare('
            UPDATE jugadores
            SET nombre = ?, pais = ?, posicion = ?, puntaje = ?, fecha_nacimiento = ?, id_equipo = ?
            WHERE id_jugador = ?
        ');

        $query->execute([$nombre, $pais, $posicion, $puntaje, $fecha_nacimiento, $id_equipo, $id_jugador]);
    }
}


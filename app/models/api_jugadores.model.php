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

    public function getPlayersOrdenados($sinGoles = false, $orderBy = false, $dir = null) {

        $sql = 'SELECT * FROM jugadores';
        $params = [];
        
        if ($sinGoles) {
            $sql .= ' WHERE goles = 0';
        }
        
        if ($orderBy) {

            $categoria = ['nombre', 'pais', 'altura', 'goles'];
            if (!in_array($orderBy,$categoria)) {
                $orderBy = 'nombre';
            }       
            
            $sql .= ' ORDER BY ' . $orderBy;
            
            if ($dir === 'DESC') {
                $sql .= ' DESC';
            } else {
                $sql .= ' ASC';
            }
        }

        $query = $this->db->prepare($sql);
        $query->execute();
        $jugadores = $query->fetchAll(PDO::FETCH_OBJ);
    
        return $jugadores;

        
    }


    public function getJugador($id) {
        $query = $this->db->prepare('SELECT * FROM jugadores WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function insertJugador($equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura,$goles) {
        $query = $this->db->prepare('
            INSERT INTO jugadores (`id_equipos`, `nombre`, `pais`, `pierna_buena`, `posicion`, `fecha_nacimiento`, `altura`, `goles`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');

        $query->execute([$equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura,$goles]);

        return $this->db->lastInsertId();
    }

    public function deleteJugador($id) {
        $query = $this->db->prepare('DELETE FROM jugadores WHERE id= ?');
        $query->execute([$id]);
    }

    public function updateJugador($id,$equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura,$goles) {
        $query = $this->db->prepare('
            UPDATE jugadores  SET id_equipos = ?, nombre = ?, pais = ?, pierna_buena = ?, posicion = ?, fecha_nacimiento = ? , altura = ?, goles = ? WHERE id=? ');

        $query->execute([$equipo,$nombre,$pais,$pieBueno,$posicion,$nacimiento,$altura,$goles,$id]);
    }



    public function getequipo($id) {
        $query = $this->db->prepare('SELECT * FROM equipos WHERE id = ?');
        $query->execute([$id]);
        $equipo = $query->fetch(PDO::FETCH_OBJ);
        return $equipo;
    }
}


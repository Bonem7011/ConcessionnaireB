<?php
class ModeleDAO {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }


    public function getByMarque($id_marque) {
        $stmt = $this->db->prepare("SELECT * FROM modele WHERE id_marque = ?");
        $stmt->execute([$id_marque]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, "Modele");
    }


    public static function getModeleById($id) {
        require_once __DIR__ . "/../db/db_pg_connect.php";
        $pdo = getConnection();
        $sql = "SELECT * FROM modele WHERE id_modele = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if ($row) {
            return new Modele(
                $row['id_modele'],
                $row['nom_modele'],
                $row['id_marque'],
                $row['motorisation'],
                $row['image']
            );
        } else {
            return null;
        }
    }


}



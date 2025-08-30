<?php
class UtilisateurDAO {
    private $db;

    public function __construct() {
        $this->db = getConnection();
    }

    public function insert(Utilisateur $utilisateur) {
        $stmt = $this->db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, role)
                                    VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $utilisateur->getNom(),
            $utilisateur->getPrenom(),
            $utilisateur->getEmail(),
            password_hash($utilisateur->getMotDePasse(), PASSWORD_DEFAULT),
            $utilisateur->getTelephone(),
            $utilisateur->getRole()
        ]);
    }

    public function authenticate($email, $mot_de_passe) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($mot_de_passe, $row['mot_de_passe'])) {
            return new Utilisateur(
                $row['id_utilisateur'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['mot_de_passe'],
                $row['telephone'],
                $row['role']
            );
        }

        return null;
    }

    public function getUtilisateurByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Utilisateur(
                $row['id_utilisateur'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['mot_de_passe'],
                $row['telephone'],
                $row['role']
            );
        }

        return null;
    }

    public function getAllUtilisateurs() {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $utilisateurs = [];
        foreach ($rows as $row) {
            $utilisateurs[] = new Utilisateur(
                $row['id_utilisateur'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['mot_de_passe'],
                $row['telephone'],
                $row['role']
            );
        }

        return $utilisateurs;
    }


    public function update(Utilisateur $utilisateur) {
        $stmt = $this->db->prepare("
        UPDATE utilisateurs 
        SET nom = ?, prenom = ?, email = ?, telephone = ?, role = ? 
        WHERE id_utilisateur = ?
    ");

        $stmt->execute([
            $utilisateur->getNom(),
            $utilisateur->getPrenom(),
            $utilisateur->getEmail(),
            $utilisateur->getTelephone(),
            $utilisateur->getRole(),
            $utilisateur->getId()
        ]);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Utilisateur(
                $row['id_utilisateur'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['mot_de_passe'],
                $row['telephone'],
                $row['role']
            );
        }

        return null;
    }


}

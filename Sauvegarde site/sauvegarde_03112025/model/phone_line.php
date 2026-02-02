<?php 

// Modèle de classe pour la table Phone_line 

class PhoneLineRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // -------------- FONCTION REQUETE SQL DE RECUPERATION DE TOUS LES ENREGISTREMENTS DE LA TABLE --------------
    public function getAll($sort = 'building_name', $order = 'asc', $search = '') {

        // Colonnes autorisées pour le tri
        $sortableColumns = ['phone_line_number', 'phone_line_status', 'phone_line_termination_number', 'phone_line_box_return_date', 'agent_fullname', 'building_name'];

        // Validation du tri
        $sort = in_array($sort, $sortableColumns) ? $sort : 'phone_line_number';
        $order = in_array(strtolower($order), ['asc', 'desc']) ? strtolower($order) : 'asc';

        $params = [];

        // Préparation de la requête SQL
        $sql = "SELECT
            phone_line.phone_line_id,
            phone_line.phone_line_number, 
            phone_line.phone_line_status, 
            phone_line.phone_line_termination_number,
            phone_line.phone_line_box_return_date, 
            CONCAT(agent.agent_firstname, ' ', agent.agent_lastname) AS agent_fullname,
            building.building_name AS building_name
            FROM phone_line
            LEFT JOIN agent ON phone_line.phone_line_agent_id = agent.agent_id
            LEFT JOIN building ON phone_line.phone_line_building_id = building.building_id";

        //Si recherche, ajouter un WHERE

        if (!empty($search)) {
            $sql .= " WHERE 
                phone_line_number LIKE :search OR 
                phone_line_status LIKE :search OR
                phone_line_termination_number LIKE :search OR
                phone_line_box_return_date LIKE :search OR
                CONCAT(agent.agent_firstname, ' ', agent.agent_lastname) LIKE :search OR
                building_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        // Ajouter l'ordre
        $sql .= " ORDER BY $sort $order";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------- FONCTION DE COMPTAGE UTILE A LA PAGINATION --------------
    public function countAll($search = '') {

        $sql = "SELECT COUNT(*) 
                FROM phone_line
                LEFT JOIN agent ON agent.agent_id = phone_line.phone_line_agent_id
                LEFT JOIN building ON building.building_id = phone_line_building_id";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE phone_line_number LIKE :search 
                      OR building.building_name LIKE :search 
                      OR agent.agent_firstname LIKE :search
                      OR agent.agent_lastname LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // -------------- FONCTION REQUETE SQL DE RECUPERATION D'UN ENREGISTREMENT EN FONCTION DE L'ID --------------
    public function getById(int $id): ?array {

        $sql = "SELECT 
                phone_line.*, 
                CONCAT(agent.agent_firstname, ' ', agent.agent_lastname) AS agent_fullname,
                building.building_name AS building_name
                FROM phone_line
                LEFT JOIN agent ON phone_line.phone_line_agent_id = agent.agent_id
                LEFT JOIN building ON phone_line.phone_line_building_id = building.building_id
                WHERE phone_line.phone_line_id = :id";  
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);  
            $phone_line = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$phone_line) {
            return null;
        }

        // Récupération de tous les numéros SDA associés à la ligne téléphonique
        $sql_sda = "SELECT sda_id, sda_number FROM sda_number WHERE sda_phone_line_id = :id";
        $stmt = $this->pdo->prepare($sql_sda);
        $stmt->execute([':id' => $id]);
        $sda_numbers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // On retourne tout sous forme de tableau 
        $phone_line['sda_numbers'] = $sda_numbers;

        return $phone_line;

    }

    // -------------- FONCTION REQUETE SQL D'AJOUT D'UN ENREGISTREMENT--------------
    public function addPhoneLine($data) {
         
        $sql = "INSERT INTO phone_line (
                phone_line_number, 
                phone_line_status, 
                phone_line_termination_number, 
                phone_line_box_return_date, 
                phone_line_agent_id, 
                phone_line_building_id
                ) VALUES (
                :phone_line_number, 
                :phone_line_status, 
                :phone_line_termination_number, 
                :phone_line_box_return_date, 
                :phone_line_agent_id, 
                :phone_line_building_id
                )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':phone_line_number' => $data['phone_line_number'],
            ':phone_line_status' => $data['phone_line_status'],
            ':phone_line_termination_number' => $data['phone_line_termination_number'] ?? null,
            ':phone_line_box_return_date' => $data['phone_line_box_return_date'] ?? null, 
            ':phone_line_agent_id' => $data['phone_line_agent_id'],
            ':phone_line_building_id' => $data['phone_line_building_id']
        ]);
    }

    // -------------- FONCTION REQUETE SQL DE MODIFICATION D'UN ENREGISTREMENT -------------- 
    public function updatePhoneLine($id, $data) {
        $sql = "UPDATE phone_line
                SET phone_line_number = :phone_line_number, 
                    phone_line_status = :phone_line_status, 
                    phone_line_termination_number = :phone_line_termination_number,
                    phone_line_box_return_date = :phone_line_box_return_date,
                    phone_line_agent_id = :phone_line_agent_id,
                    phone_line_building_id = :phone_line_building_id  
                WHERE phone_line_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':phone_line_number' => $data['phone_line_number'],
            ':phone_line_status' => $data['phone_line_status'],
            ':phone_line_termination_number' => $data['phone_line_termination_number'] ?? null,
            ':phone_line_box_return_date' => $data['phone_line_box_return_date'] ?? null,
            ':phone_line_agent_id' => $data['phone_line_agent_id'],
            ':phone_line_building_id' => $data['phone_line_building_id'],
            ':id' => $id 
        ]);
    }

    // -------------- FONCTION REQUETE SQL DE SUPPRIMER UN ENREGISTREMENT --------------
    public function deletePhoneLine($id) {

        // Supprime la ligne téléphonique.
        $sql = "DELETE FROM phone_line WHERE phone_line_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    //-------------- FONCTION REQUETE SQL RECUPERANT LES FK --------------
    public function getAllAgents() {

        // Récupération des agents pour les afficher dans un select
        $sql = "SELECT agent_id, agent_firstname, agent_lastname,
                    CONCAT(agent.agent_firstname, ' ', agent.agent_lastname) AS agent_fullname
                    FROM agent
                    ORDER BY agent_fullname ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllBuildings() {

        // Récupération des bâtiments pour les afficher dans le select
        $sql = "SELECT building_id, building_name
                FROM building
                ORDER BY building_name ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
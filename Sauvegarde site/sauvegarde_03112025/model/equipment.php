<?php

// Modèle de classe pour la table Equipment

class EquipmentRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // -------- FONCTION PERMETTANT DE RECUPERER TOUS LES EQUIPEMENTS -------- 
    public function getAllEquipments(string $type, string $sort = 'equipment_series_number', string $order = 'asc', string $search = '', ?int $limit = null, ?int $offset = null): array {

        $sortableColumns = ['equipment_series_number', 'equipment_model', 'equipment_type'];
        $sort = in_array($sort, $sortableColumns) ? $sort : 'equipment_series_number';
        $order = in_array(strtolower($order), ['asc', 'desc']) ? strtolower($order) : 'asc';

        $params = [':type' => $type];

        $sql = "SELECT
                    equipment_id,
                    equipment_series_number,
                    equipment_model,
                    equipment_type
                FROM equipment
                WHERE equipment_type = :type";

        if (!empty($search)) {
            $sql .= " AND (
                        equipment_series_number LIKE :search OR
                        equipment_model LIKE :search OR
                        equipment_type LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY $sort $order";

        if($limit !== null && $offset !== null) {
            $sql .= " LIMIT :offset, :limit";
        }

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $val) {

            $stmt->bindValue($key, $val);
        }

        if ($limit !== null && $offset !== null) {

            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------- FONCTION DE COMPTAGE UTILE A LA PAGINATION --------

    // Comptage des Box
    public function countAllBox($search = '') {

        $sql = "SELECT COUNT(*)
                FROM equipment
                WHERE equipment_type = 'box'";
        $params = [];

        if(!empty($search)) {

            $sql .= " WHERE equipment_model LIKE :search
                      OR equipment_series_number LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // Comptage des routeurs
    public function countAllRouteur($search = '') {

        $sql = "SELECT COUNT(*)
                FROM equipment
                WHERE equipment_type = 'routeur'";
        $params = [];

        if(!empty($search)) {

            $sql .= " WHERE equipment_model LIKE :search
                      OR equipment_series_number LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // Comptage des transmetteur
    public function countAllTransmetteur($search = '') {

        $sql = "SELECT COUNT(*)
                FROM equipment
                WHERE equipment_type = 'transmetteur'";
        $params = [];

        if(!empty($search)) {

            $sql .= " WHERE equipment_model LIKE :search
                      OR equipment_series_number LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // -------- FONCTION PERMETTANT DE RECUPERER LES INFORMATION D'UNE BOX SELON SON ID -------- 
    public function getBoxById(int $id): ?array {

        $sql = "SELECT 
            equipment_series_number, 
            equipment_model, 
            equipment_type 
        FROM equipment 
        WHERE equipment_type = 'box' AND equipment_id = :id ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $equipment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $equipment;
    }

    // -------- FONCTION PERMETTANT DE RECUPERER LES INFORMATION D'UN ROUTEUR SELON SON ID --------
    public function getRouteurById(int $id): ?array {

        $sql = "SELECT 
            equipment_series_number, 
            equipment_model, 
            equipment_type 
        FROM equipment 
        WHERE equipment_type = 'routeur' AND equipment_id = :id ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $equipment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $equipment;
    }

    // -------- FONCTION PERMETTANT DE RECUPERER LES INFORMATION D'UN TRANSMETTEUR SELON SON ID -------- 
    public function getTransmetteurById(int $id): ?array {

        $sql = "SELECT 
            equipment_series_number, 
            equipment_model, 
            equipment_type 
        FROM equipment 
        WHERE equipment_type = 'transmetteur' AND equipment_id = :id ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $equipment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $equipment;
    }

    // -------- FONCTION PERMETTANT L'AJOUT D'UN EQUIPEMENT -------- 
    public function addEquipment($data) {

        $sql = "INSERT INTO equipment (
                equipment_series_number, 
                equipment_model, 
                equipment_type
                ) VALUES (
                :equipment_series_number, 
                :equipment_model, 
                :equipment_type
                )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':equipment_series_number' => $data['equipment_series_number'],
            ':equipment_model' => $data['equipment_model'],
            ':equipment_type' => $data['equipment_type']
        ]);
    }

    // -------- FONCTION PERMETTANT DE MODIFIER UNE BOX --------  
    public function updateBox($id, $data) {

        $sql = "UPDATE equipment
                        SET equipment_series_number = :equipment_series_number, 
                            equipment_model = :equipment_model,
                            equipment_type = :equipment_type 
                        WHERE equipment_id = :id
                        AND equipment_type = 'box'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':equipment_series_number' => $data['equipment_series_number'],
            ':equipment_model' => $data['equipment_model'],
            ':equipment_type' => $data['equipment_type'],
            ':id' => $id
        ]);
    }

    // -------- FONCTION PERMETTANT DE MODIFIER UN ROUTEUR -------- 
    public function updateRouteur($id, $data) {

        $sql = "UPDATE equipment
                        SET equipment_series_number = :equipment_series_number, 
                            equipment_model = :equipment_model,
                            equipment_type = :equipment_type 
                        WHERE equipment_id = :id
                        AND equipment_type = 'routeur'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':equipment_series_number' => $data['equipment_series_number'],
            ':equipment_model' => $data['equipment_model'],
            ':equipment_type' => $data['equipment_type'],
            ':id' => $id
        ]);
    }

    // -------- FONCTION PERMETTANT DE MODIFIER UN TRANSMETTEUR -------- 
    public function updateTransmetteur($id, $data) {

        $sql = "UPDATE equipment
                        SET equipment_series_number = :equipment_series_number, 
                            equipment_model = :equipment_model,
                            equipment_type = :equipment_type 
                        WHERE equipment_id = :id
                        AND equipment_type = 'transmetteur'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':equipment_series_number' => $data['equipment_series_number'],
            ':equipment_model' => $data['equipment_model'],
            ':equipment_type' => $data['equipment_type'],
            ':id' => $id
        ]);
    }

    // -------- FONCTION PERMETTANT DE SUPPRIMER UN EQUIPEMENT -------- 
    public function deleteEquipment($id, $type) {

        $sql = "DELETE FROM equipment WHERE equipment_id = :id AND equipment_type = :type";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':type' => $type
        ]);
    }
}
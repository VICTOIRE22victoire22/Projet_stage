<?php

// Modèle de classe pour la table Building

class BuildingRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // -------------- FONCTION REQUETE SQL DE RECUPERATION DE TOUS LES ENREGISTREMENTS DE LA TABLE --------------
    public function getAll($sort = 'building_name', $order = 'asc', $search = '', $limit = null, $offset = null) {
        
        // Colonnes autorisées pour le tri
        $sortableColumns = ['building_name', 'building_address', 'building_erp_category', 'site_name'];

        // Validation du tri
        $sort = in_array($sort, $sortableColumns) ? $sort : 'building_name';
        $order = in_array(strtolower($order), ['asc', 'desc']) ? strtolower($order) : 'asc';

        $params = [];

        // Préparation de la requête SQL
        $sql = "SELECT 
            building.building_id, 
            building.building_name, 
            building.building_address, 
            building.building_erp_category, 
            site.site_name AS site_name 
        FROM building
        LEFT JOIN site ON building.building_site_id = site.site_id";

        //Si recherche, ajouter un WHERE
        if (!empty($search)) {
            $sql .= " WHERE 
                building_name LIKE :search OR 
                building_address LIKE :search OR
                building_erp_category LIKE :search OR
                site.site_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        // Ajouter l'ordre
        $sql .= " ORDER BY $sort $order";

        // Pagination SQL (LIMIT + OFFSET)
        if($limit !== null && $offset !== null) {
            $sql .= " LIMIT :offset, :limit";
        }

        $stmt = $this->pdo->prepare($sql);

        // Bind dynamique 
        foreach($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        if($limit !== null && $offset !== null) {
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------- FONCTION DE COMPTAGE UTILE A LA PAGINATION --------------
    public function countAll($search = '') {

        $sql = "SELECT COUNT(*) 
                FROM building
                LEFT JOIN site ON building.building_site_id = site.site_id";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE building_name LIKE :search 
                      OR building_address LIKE :search 
                      OR site.site_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // -------------- FONCTION REQUETE SQL DE RECUPERATION D'UN ENREGISTREMENT EN FONCTION DE L'ID --------------
    public function getById(int $id): ?array {

        $sql = "SELECT 
            building.building_id, 
            building.building_name, 
            building.building_address, 
            building.building_erp_category,
            building.building_site_id, 
            site.site_name AS site_name 
        FROM building
        LEFT JOIN site ON building.building_site_id = site.site_id
        WHERE building.building_id = :id"; 
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $building = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$building) {
            return null;
        }

        return $building;
    }
    

    // -------------- FONCTION REQUETE SQL D'AJOUT D'UN ENREGISTREMENT--------------
    public function addBuilding($data) {

        $sql = "INSERT INTO building (
                building_name,
                building_address,
                building_erp_category,
                building_site_id
                ) VALUES (
                :building_name,
                :building_address,
                :building_erp_category,
                :building_site_id
                )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':building_name' => $data['building_name'],
            ':building_address' => $data['building_address'],
            ':building_erp_category' => $data['building_erp_category'],
            ':building_site_id' => $data['building_site_id']
        ]);
    }

    // -------------- FONCTION REQUETE SQL DE MODIFICATION D'UN ENREGISTREMENT --------------
    public function updateBuilding($id, $data) {

        $sql = "UPDATE building
                       SET building_name = :building_name,
                           building_address = :building_address,
                           building_erp_category = :building_erp_category,
                           building_site_id = :building_site_id
                      WHERE building_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':building_name' => $data['building_name'],
            ':building_address' => $data['building_address'],
            ':building_erp_category' => $data['building_erp_category'],
            ':building_site_id' => $data['building_site_id'],
            ':id' => $id
        ]);   
    }

    // -------------- FONCTION REQUETE SQL DE SUPPRIMER UN ENREGISTREMENT --------------
    public function deleteBuilding($id) {

        // Supprime le bâtiment.
        $sql = "DELETE FROM building WHERE building_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    //-------------- FONCTION REQUETE SQL RECUPERANT LES FK --------------
    public function getAllSites() {

        // Récupération des sites pour les afficher dans le select
        $sql = "SELECT  site_id, site_name  FROM site ORDER BY site_name ASC"; 
        $stmt = $this->pdo->query($sql); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
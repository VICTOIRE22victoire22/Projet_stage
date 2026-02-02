
<?php

// Modèle de classe pour la table Agent

class AgentRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }


    // -------------- FONCTION REQUETE SQL DE RECUPERATION DE TOUS LES ENREGISTREMENTS DE LA TABLE --------------
    public function getAll($sort = 'agent_firstname', $order = 'asc', $search = '', $limit = null, $offset = null) {

        // Colonnes autorisées pour le tri
        $sortableColumns = ['agent_firstname', 'agent_lastname', 'agent_service'];

        // Validation du tri
        $sort = in_array($sort, $sortableColumns) ? $sort : 'agent_firstname';
        $order = in_array(strtolower($order), ['asc', 'desc']) ? strtolower($order) : 'asc';

        $params = [];

        // Préparation de la requête SQL
        $sql = "SELECT 
            agent_id, 
            agent_firstname, 
            agent_lastname, 
            agent_service 
        FROM agent";

        //Si recherche, ajouter un WHERE
    
        if (!empty($search)) {
            $sql .= " WHERE 
                agent_firstname LIKE :search OR 
                agent_lastname LIKE :search OR
                agent_service LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        // Ajouter l'ordre
        $sql .= " ORDER BY $sort $order";

        // Pagination SQL (LIMIT + OFFSET)
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :offset, :limit";
        }

        $stmt = $this->pdo->prepare($sql);

        // Bind dynamique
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

    // -------------- FONCTION DE COMPTAGE UTILE A LA PAGINATION --------------
    public function countAll($search = '') {

        $sql = "SELECT COUNT(*) FROM agent";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE agent_firstname LIKE :search OR agent_lastname LIKE :search OR agent_service LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // -------------- FONCTION REQUETE SQL DE RECUPERATION D'UN ENREGISTREMENT EN FONCTION DE L'ID --------------
    public function getById(int $id): ?array {

        $sql = "SELECT
            agent_id,
            agent_firstname,
            agent_lastname,
            agent_service
        FROM agent 
        WHERE agent_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $agent = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$agent) {
            return null;
        }

        return $agent;
    }


    // -------------- FONCTION REQUETE SQL D'AJOUT D'UN ENREGISTREMENT--------------
    public function addAgent($data) {

        $sql = "INSERT INTO agent (
                agent_firstname, 
                agent_lastname, 
                agent_service
                ) VALUES (
                :agent_firstname, 
                :agent_lastname, 
                :agent_service
                )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':agent_firstname' => $data['agent_firstname'],
            ':agent_lastname' => $data['agent_lastname'],
            ':agent_service' => $data['agent_service']
        ]);
    }

    // -------------- FONCTION REQUETE SQL DE MODIFICATION D'UN ENREGISTREMENT --------------
    public function updateAgent($id, $data) {

        $sql = "UPDATE agent 
                        SET agent_firstname = :agent_firstname, 
                            agent_lastname = :agent_lastname, 
                            agent_service = :agent_service 
                        WHERE agent_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':agent_firstname' => $data['agent_firstname'],
            ':agent_lastname' => $data['agent_lastname'],
            ':agent_service' => $data['agent_service'],
            ':id' => $id
        ]);
    }

    // -------------- FONCTION REQUETE SQL DE SUPPRIMER UN ENREGISTREMENT --------------
    public function deleteAgent($id) {

        // Tableau des correspondances exactes table => clé étrangère
        $foreignKeys = [
            'phone_line' => 'phone_line_agent_id',
            'mobile' => 'mobile_agent_id',
            'phone' => 'phone_agent_id'
        ];

        // Nullifie toutes les clés étrangères avant suppression.
        foreach ($foreignKeys as $table => $column) {
            $sql = "UPDATE $table SET $column = NULL WHERE $column = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
        }

        // Supprime la ligne téléphonique.
        $sql = "DELETE FROM agent WHERE agent_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}

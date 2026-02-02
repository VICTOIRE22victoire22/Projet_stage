<?php

    // Controller pour la table Phone. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (EquipmentRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/equipment.php'; 
    require_once __DIR__ . '/../traitement_form.php'; 

    class EquipmentController
    {
        private EquipmentRepository $equipmentRepo;

        public function __construct(PDO $pdo)
        {
            $this->equipmentRepo = new EquipmentRepository($pdo);
        }

       // -------------- FONCTION AFFICHANT LA LISTE DES EQUIPEMENT SELON LE TYPE -------------- 
       public function index(string $type) {

            // Validation du type
            $validTypes = ['box', 'routeur', 'transmetteur'];
            if(!in_array($type, $validTypes)) {
                http_response_code(404);
                echo "<p>Type d'équipement invalide.</p>";
                exit;
            }

            // Récupération des paramètres de tri et de recherches depuis l'URL ou définition de valeurs par défaut.
            $search = $_GET['search'] ?? '';                // Terme de recherche
            $sort = $_GET['sort'] ?? 'equipment_series_number';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';             // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            //-------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_equipment'], $_POST['equipment_id'])) {

                $this->equipmentRepo->deleteEquipment((int)$_POST['equipment_id'], $type);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=equipment/index&type={$type}");
                exit;       // Stop l'exécution du script.
            }

            //-------------- RECUPERATION DES DONNEES SELON LE TYPE --------------
            $equipments = $this->equipmentRepo->getAllEquipments($type, $sort, $order, $search);

            // Définition des colonnes à afficher
            $colonnes = [
                'equipment_series_number' => 'N° de série',
                'equipment_model' => 'Modèle',
                'equipment_type' => 'Type'
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if ($order === 'asc') {
                        $arrow = ' ▲';      // flèche vers le haut = tri asc
                        $newOrder = 'desc';
                    } else {
                        $arrow = ' ▼';      // flèche vers le bas = tri desc
                        $newOrder = 'asc';
                    }
                }

                // Construction de l'URL avec paramètres de tri mis à jour
                $params = $_GET;
                $params['sort'] = $colonne;
                $params['order'] = $newOrder;
                $url = '?' . http_build_query($params);

                $triInfos[$colonne] = [
                    'arrow' => $arrow,
                    'url' => $url
                ];
            }

            $type = $_GET['type'] ?? 'transmetteur'; // valeur par défaut
            $type_labels = [
                'transmetteur' => 'TRANSMETTEURS',
                'routeur' => 'ROUTEURS',
                'box' => 'BOX',
            ];

            // Chargement de la vue correspondante 
            require __DIR__ . "/../views/equipment/equipment_index.php";
       }

       //-------------- FONCTION AFFICHANT LE DETAIL D'UN EQUIPEMENT --------------
       public function detail(string $type, int $id) {
        
            $equipment = match ($type) {
                'box' => $this->equipmentRepo->getBoxById($id),
                'routeur' => $this->equipmentRepo->getRouteurById($id),
                'transmetteur' => $this->equipmentRepo->getTransmetteurById($id),
                default => null
            };

            if (!$equipment) {
                http_response_code(404);
                echo "<p>Equipement intoruvable.</p>";
                exit;
            }

            $type = $_GET['type'] ?? 'transmetteur'; // valeur par défaut

            // Chargement de la vue 
            require __DIR__ . "/../views/equipment/equipment_{$type}_detail.php";
       }

       // -------------- FONCTION PERMETTANT L'AJOUT D'UN EQUIPEMENT --------------
       public function add() {

            $type = $_GET['type'] ?? null;
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = [
                    'equipment_series_number' => valide_donnees($_POST['equipment_series_number'] ?? ''),
                    'equipment_model' => valide_donnees($_POST['equipment_model'] ?? ''),
                    'equipment_type' => $type
                ];
            
                if ($this->validateEquipment($data)) {
                    $this->equipmentRepo->addEquipment($data);
                    header("Location: /index.php?page=equipment/index&type=" . urlencode($data['equipment_type']));
                    exit;
                } else {
                    echo "<p>Données invalides ou incomplètes.</p>";
                }
            }

            $type_label = $_GET['type'] ?? 'transmetteur'; // valeur par défaut

            require __DIR__ . "/../views/equipment/equipment_form.php";
       }

       // -------------- FONCTION PERMETTANT LA MODFICATION D'UN EQUIPMENT --------------
       public function edit(string $type, int $id ) {

            $equipment = match ($type) {
                'box' => $this->equipmentRepo->getBoxById($id),
                'routeur' => $this->equipmentRepo->getRouteurById($id),
                'transmetteur' => $this->equipmentRepo->getTransmetteurById($id),
                default => null
            };

            // Si aucun equipement n'est trouvé on arrête le script
            if (!$equipment) {
                die("Equipement introuvable.");
            }

            // Si le formulaire est soumis 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'equipment_series_number' => valide_donnees($_POST['equipment_series_number'] ?? ''),
                    'equipment_model' => valide_donnees($_POST['equipment_model']),
                    'equipment_type' => $type
                ];

                if ($this->validateEquipment($data)) {
                    match ($type) {
                        'box' => $this->equipmentRepo->updateBox($id, $data),
                        'routeur' => $this->equipmentRepo->updateTransmetteur($id, $data),
                        'transmetteur' => $this->equipmentRepo->updateTransmetteur($id, $data)
                    };

                    header("Location: /index.php?page=equipment/index&type={$type}");
                    exit;
                } else {
                    echo "<p>Données invalides ou incomplètes. </p>";
                }
            }

            $types = ['box', 'routeur', 'transmetteur'];

            // Préparation des variables pour la vue 
            $equipment_series_number = $equipment['equipment_series_number'] ?? '';
            $equipment_model = $equipment['equipment_model'] ?? '';
            $equipment_type = $equipment['equipment_type'] ?? $type;
            
            $type_label = $_GET['type'] ?? 'transmetteur'; // valeur par défaut

            require __DIR__ . "/../views/equipment/equipment_{$type}_edit_form.php";
       }

       // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
       private function validateEquipment(array $data): bool
       {
            if (empty($_POST['equipment_series_number'])) {
                return false;
            }
            if (empty($_POST['equipment_model'])) {
                return false;
            }
            if (empty($_POST['equipment_type'])) {
                return false;
            }

            // tout est OK
            return true;
       }
    }
?>
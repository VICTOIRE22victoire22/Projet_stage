<?php

    // Controller pour la table Emergency. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (EmergencyRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/emergency.php';       // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';      // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

    class EmergencyController {
        private EmergencyRepository $emergencyRepo;     // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec la connexion PDO passée en argument.
            $this->emergencyRepo = new EmergencyRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUTES LES URGENCES (page emergency_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri et de recherche depuis l'URL ou définition de valeur par défaut.
            $search = $_GET['search'] ?? '';                // Terme de recherche
            $sort = $_GET['sort'] ?? 'phone_line_number';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';             // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            //-------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer :
            if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_emergency'], $_POST['emergency_id'])) {

                $this->emergencyRepo->deleteEmergency((int)$_POST['emergency_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=emergency/index");
                exit;       // Stop le script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES URGENCES AVEC FILTRE, TRI ET PAGINATION --------------

            // Récupère la liste des urgences avec le tri, la recherche et l'ordre.
            $total_results = $this->emergencyRepo->countAll($search);
            $emergencies = $this->emergencyRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue.
            $colonnes = [
                'phone_line_number' => 'Ligne téléphonique',
                'building_name' => 'Bâtiment',
                'equipment_model' => 'Equipement',
                'emergency_type' => "Type d'urgence"
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if($order === 'asc') {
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
    
                // AJOUT ODILE DEBUT //

                $triInfos[$colonne] = [
                'arrow' => $arrow,
                'url' => '?' . http_build_query($params)
                ];
            }
                // AJOUT ODILE FIN //


            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/emergency/emergency_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UNE URGENCE (page emergency_detail.php). --------------
        public function detail(int $id) {
            
            // Récupération des informations d'une urgence depuis la BDD.
            $emergency = $this->emergencyRepo->getById($id);

            // Si aucune urgence n'est trouvée, on renvoie une erreur 404.
            if(!$emergency) {
                http_response_code(404);
                echo "<p>Urgence introuvable.</p>";
                exit;
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/emergency/emergency_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UNE URGENCE (page emergency_form.php). --------------
        public function add() {

            $phone_lines = $this->emergencyRepo->getAllPhoneLines();
            $buildings = $this->emergencyRepo->getAllBuildings();
            $equipments = $this->emergencyRepo->getAllEquipments();

            // Tableau définissant les statuts possibles pour les urgences: 
            $types = ['alarme intrusion', 'alarme incendie', 'ascenseur', "bouton urgence"];

            // Si le formulaire a été soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Vérifie et récupère les données du formulaire.
                $data = [
                    'emergency_phone_line_id' => isset($_POST['emergency_phone_line_id']) && $_POST['emergency_phone_line_id']!== '' ? (int) $_POST['emergency_phone_line_id'] : null,
                    'emergency_building_id' => isset($_POST['emergency_building_id']) && $_POST['emergency_building_id'] !== '' ? (int) $_POST['emergency_building_id'] : null,
                    'emergency_equipment_id' => isset($_POST['emergency_equipment_id']) && $_POST['emergency_equipment_id'] !== '' ? (int) $_POST['emergency_equipment_id'] : null,
                    'emergency_type' => $_POST['emergency_type']
                ];

                // // Vérifie la validité des données
                // if($this->validateEmergency($data)) {
                //     // Ajoute en base de données
                //     $this->emergencyRepo->addEmergency($data);

                //     // Redirection vers la liste des urgences après ajout.
                //     header("Location: /index.php?page=emergency/index");
                //     exit;

                // AJOUT ODILE DEBUT //

                if($this->validateEmergency($data)) {
                    // Ajout en base
                    $this->emergencyRepo->addEmergency($data);

                    // Préserver les paramètres de la liste
                $params = [
                    'page' => 'emergency/index',
                    'limit' => $_GET['limit'] ?? 10,
                    'search' => $_GET['search'] ?? '',
                    'sort' => $_GET['sort'] ?? 'emergency_phone_line',
                    'order' => $_GET['order'] ?? 'asc',
                    'page_number' => $_GET['page_number'] ?? 1,
                ];

                header("Location: /index.php?" . http_build_query($params));
                exit;

                // AJOUT ODILE FIN //

                } else {
                    // Si les données sont incorrectes, on affiche un message d'erreur
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/emergency/emergency_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UNE URGENCE (page emergency_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère l'urgence correspondante à l'ID fourni.
            $emergency = $this->emergencyRepo->getByID($id);
            $phone_lines = $this->emergencyRepo->getAllPhoneLines();
            $buildings = $this->emergencyRepo->getAllBuildings();
            $equipments = $this->emergencyRepo->getAllEquipments();

            // Tableau définissant les statuts possibles pour les urgences: 
            $types = ['alarme intrusion', 'alarme incendie', 'ascenseur', "bouton urgence"];

            // Si aucune urgence n'est trouvée, on arrête le script
            if (!$emergency) {
                echo "<p>Urgence intoruvable. </p>";
                exit;
            }

            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Vérifie et récupère les nouvelles valeurs saisies.
                $data = [
                    'emergency_phone_line_id' => isset($_POST['emergency_phone_line_id']) && $_POST['emergency_phone_line_id']!== '' ? (int) $_POST['emergency_phone_line_id'] : null,
                    'emergency_building_id' => isset($_POST['emergency_building_id']) && $_POST['emergency_building_id'] !== '' ? (int) $_POST['emergency_building_id'] : null,
                    'emergency_equipment_id' => isset($_POST['emergency_equipment_id']) && $_POST['emergency_equipment_id'] !== '' ? (int) $_POST['emergency_equipment_id'] : null,
                    'emergency_type' => $_POST['emergency_type']
                ];

                // Vérife que les données sont valides avant mise à jour
                if ($this->validateEmergency($data)) {

                    // Mise à jour
                    $this->emergencyRepo->updateEmergency($id, $data);

                    // AJOUT ODILE DEBUT //

                    // Préserver les paramètres de la liste

                    $params = [
                        'page' => 'emergency/index',
                        'limit' => $_GET['limit'] ?? 10,
                        'search' => $_GET['search'] ?? '',
                        'sort' => $_GET['sort'] ?? 'emergency_phone_line',
                        'order' => $_GET['order'] ?? 'asc',
                        'page_number' => $_GET['page_number'] ?? 1,
                    ]; 
                
                    header("Location: /index.php?" . http_build_query($params));
                    exit;
                } else {
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }

                // AJOUT ODILE FIN //      

                //     // Redirection vers la liste des urgence après modification
                //     header("Location: /index.php?page=emergency/index");
                //     exit;
                // } else {

                //     // Message d'erreur si les données sont incorrectes.
                //     echo "Les données sont erronées ou incomplètes.";
                // }

                // On réaffiche les valeurs contenues en BDD.
                $emergency_phone_line_id = $data['emergency_phone_line_id'];
                $emergency_building_id = $data['emergency_building_id'];
                $emergency_equipment_id = $data['emergency_equipment_id'];
                $emergency_type = $data['emergency_type'];

            } else {
                // Si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $emergency_phone_line_id = $emergency['emergency_phone_line_id'];
                $emergency_building_id = $emergency['emergency_building_id'];
                $emergency_equipment_id = $emergency['emergency_equipment_id'];
                $emergency_type = $emergency['emergency_type'];
            }

            // Chargement de la vue correpsondante (affichage de la page HTML).
            require __DIR__ . '/../views/emergency/emergency_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        private function validateEmergency(array $data): bool {

            return !empty($data['emergency_phone_line_id'])         // La ligne téléphonique ne doit pas être vide
                   && !empty($data['emergency_building_id'])       // Le bâtiment ne doit pas être vide
                   && !empty($data['emergency_equipment_id'])     // L'équipement ne doit pas être vide
                   && !empty($data['emergency_type']);           // Le type d'urgence ne doit pas être vide
        }
    }   

<?php 

    // Controller pour la table Agent. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (AgentRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/agent.php';            // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';       // Import du fichier nettoyant les données saisies dans les champs de formulaire.

    class AgentController
    {
        private AgentRepository $agentRepo; // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec la connexion PDO passée en argument.
            $this->agentRepo = new AgentRepository($pdo);
        }
     
        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES AGENTS (page agent_index.php). --------------
        public function index() {

            // Récupération des paramètre de tri, de recherche, pagination depuis l'URL.

            $search = $_GET['search'] ?? '';                  // Terme de recherche
            $sort = $_GET['sort'] ?? 'agent_firstname';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';               // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            // -------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur "supprimer":
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_agent'], $_POST['agent_id'])) {

                $this->agentRepo->deleteAgent((int)$_POST['agent_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire
                header("Location: /index.php?page=agent/index");
                exit;       // stop l'exécution du script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES AGENTS AVEC FILTRE, TRI ET PAGINATION --------------
            $total_results = $this->agentRepo->countAll($search);
            $agents = $this->agentRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue.
            $colonnes = [
                'agent_firstname' => 'Prénom',
                'agent_lastname' => 'Nom',
                'agent_service' => 'Service'
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if ($order === 'asc') {
                        $arrow = ' ▲'; // flèche vers le haut = tri asc
                        $newOrder = 'desc';
                    } else {
                        $arrow = ' ▼'; // flèche vers le bas = tri desc
                        $newOrder = 'asc';
                    }
                }

                // Construction de l'URL avec paramètres de tri mis à jour
                $params = $_GET;
                $params['sort'] = $colonne;
                $params['order'] = $newOrder;
                // $url = '?' . http_build_query($params);

                // $triInfos[$colonne] = [
                //     'arrow' => $arrow,
                //     'url' => $url
                // ];

                // AJOUT ODILE DEBUT //

                $triInfos[$colonne] = [
                'arrow' => $arrow,
                'url' => '?' . http_build_query($params)
                ];
            }
                // AJOUT ODILE FIN //

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/agent/agent_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UN AGENT (page agent_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations de l'agent depuis la BDD.
            $agent = $this->agentRepo->getById($id);

            // Si aucun agent n'est trouvé, on renvoie une erreur 404
            if(!$agent) {
                http_response_code(404);
                echo "<p>Agent introuvable.</p>";
                exit;
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/agent/agent_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN AGENT (page agent_form.php). --------------
        public function add() {

            // Si le formulaire a été soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les données du formulaire.
                $data = [
                    'agent_firstname' => valide_donnees($_POST['agent_firstname'] ?? ""),
                    'agent_lastname' => valide_donnees($_POST['agent_lastname'] ?? ""),
                    'agent_service' => valide_donnees($_POST['agent_service'] ?? "")
                ];

                // // Vérifie la validité des données 
                // if($this->validateAgent($data)) {
                //     // Ajoute l'agent en base de données
                //     $this->agentRepo->addAgent($data);

                //     // Redirection vers la liste des agents après ajout
                //     header("Location: /index.php?page=agent/index");
                //     exit;

                // AJOUT ODILE DEBUT //

                if($this->validateAgent($data)) {
                    // Ajout en base
                    $this->agentRepo->addAgent($data);

                    // Préserver les paramètres de la liste
                    $params = [
                        'page' => 'agent/index',
                        'limit' => $_GET['limit'] ?? 10,
                        'search' => $_GET['search'] ?? '',
                        'sort' => $_GET['sort'] ?? 'agent_firstname',
                        'order' => $_GET['order'] ?? 'asc',
                        'page_number' => $_GET['page_number'] ?? 1,
                    ];

                    header("Location: /index.php?" . http_build_query($params));
                    exit;

                    // AJOUT ODILE FIN //
                } else {
                    // Si les données sont incorrectes, on prépare un message d'erreur à afficher dans la vue.
                    echo  "<p>Les données sont erronées ou incomplètes.</p>";
                }
            }
                // Chargement de la vue correspondante (affichage de la page HTML)
                require __DIR__ . '/../views/agent/agent_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODIFICATION D'UN AGENT (page agent_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère l'agent correspondant à l'ID fourni.
            $agent = $this->agentRepo->getById($id);

            // Si aucun agent n'est trouvé, on arrête le script
            if (!$agent) {
                die("Agent introuvable.");
            }

            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'agent_firstname' => valide_donnees($_POST['agent_firstname'] ?? ""),
                    'agent_lastname' => valide_donnees($_POST['agent_lastname'] ?? ""),
                    'agent_service' => valide_donnees($_POST['agent_service'])
                ];

                // Vérifie la validité des données avant mise à jour
                if($this->validateAgent($data)) {
                    
                    // Mise à jour
                    $this->agentRepo->updateAgent($id, $data);

                    // Préserver les paramètres de la liste

                    $params = [
                        'page' => 'agent/index',
                        'limit' => $_GET['limit'] ?? 10,
                        'search' => $_GET['search'] ?? '',
                        'sort' => $_GET['sort'] ?? 'agent_firstname',
                        'order' => $_GET['order'] ?? 'asc',
                        'page_number' => $_GET['page_number'] ?? 1,
                    ]; 
                
                    header("Location: /index.php?" . http_build_query($params));
                    exit;
                } else {
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }                  

                // On réaffiche les valeurs contenues en BDD.
                $firstname = $data['agent_firstname'];
                $lastname = $data['agent_lastname'];
                $service = $data['agent_service'];

            } else {
                // Si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $firstname = $agent['agent_firstname'];
                $lastname = $agent['agent_lastname'];
                $service = $agent['agent_service'];
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/agent/agent_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        // Vérifie que les champs ne sont pas vides et ne contiennent pas de caractères interdits
        private function validateAgent(array $data): bool {

            return !empty($data['agent_firstname'])          // Le prénom ne doit pas être vide.
                   && !empty($data['agent_lastname'])       // Le nom de famille ne doit pas être vide.
                   && !empty($data['agent_service'])       // Le service ne doit pas être vide.
                   
                   // Les champs prénom et nom ne doivent contenir uniquement que des lettres, espaces, apostrophes ou tirets
                   && preg_match("/^[A-Za-zÀ-ÿ '-]+$/", $data['agent_firstname'])
                   && preg_match("/^[A-Za-zÀ-ÿ '-]+$/", $data['agent_lastname']);
        }
    }

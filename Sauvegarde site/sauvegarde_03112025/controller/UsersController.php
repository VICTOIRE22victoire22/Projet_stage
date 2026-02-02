<?php

    // Controller pour la table Users. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (UsersRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/users.php';             // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';        // Import du fichier nettoyant les données saisies dans les champs de formulaire.
    
    class UsersController
    {
        private UsersRepository $usersRepo;     // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec la connexion PDO passée en argument.
            $this->usersRepo = new UsersRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES UTILISATEURS (page users_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri, de recherche et pagination depuis l'URL.

            $search = $_GET['search'] ?? '';                 // Terme de recherche
            $sort = $_GET['sort'] ?? 'user_firstname';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';              // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            // -------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
            if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_users'], $_POST['user_id'])) {

                $this->usersRepo->deleteUser((int)$_POST['user_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire
                header("Location: /index.php?page=users/index");
                exit;
            }

            // -------------- RECUPERATION DU TOTAL ET DES AGENTS AVEC FILTRE, TRI ET PAGINATION --------------
            $total_results = $this->usersRepo->countAll($search);
            $users = $this->usersRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue.
            $colonnes = [
                    'user_firstname' => 'Prénom',
                    'user_lastname' => 'Nom',
                    'user_email' => 'Email',
                    'user_login' => 'Identifiant',
                    'user_role' => "Rôle"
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
            require __DIR__ . '/../views/users/users_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UN UTILISATEUR (page users_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations de l'utilisateur depuis la BDD
            $user = $this->usersRepo->getById($id);

            // Si aucun utilisateur n'est trouvé, on renvoie une erreur 404
            if(!$user) {
                http_response_code(404);
                echo "<p>Utilisateur introuvable.</p>";
                exit;
            }

            // Chargement de la vue correspondante (affichage de la HTML)
            require __DIR__ . '/../views/users/users_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN UTILISATEUR (page users_form.php). --------------
        public function add() {

            // Tableau définissant les role possibles pour un utilisateur:
            $user_roles = ['super-admin', 'admin', 'user'];

            // Si le formulaire a été soumis
            if($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Tableau des données à envoyée en BDD
                    $data = [
                        'user_firstname' => valide_donnees($_POST['user_firstname'] ?? ''),
                        'user_lastname' => valide_donnees($_POST['user_lastname'] ?? ''),
                        'user_email' => valide_donnees(filter_var($_POST['user_email'], FILTER_VALIDATE_EMAIL) ?? ''),
                        'user_login' => valide_donnees($_POST['user_login'] ?? ''),
                        'user_password' => password_hash(valide_donnees($_POST['user_password']), PASSWORD_DEFAULT),
                        'user_role' => $_POST['user_role']
                    ];

                if($this->validateUser($data)) {

                    // Ajout en base de données
                    $this->usersRepo->addUser($data);
                    header("Location: /index.php?page=users/index");
                    
                } else {
                    // Si les données sont incorrectes, on prépare un message d'erreur à afficher dans la vue.
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/users/users_form.php';    
        }

        // -------------- FONCTION PERMETTANT LA MODIFICATION D'UN UTILISATEUR (page users_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère l'utilisateur correspondant à l'ID fourni.
            $user = $this->usersRepo->getById($id);

            // Si aucun utilisateur n'est trouvé, on arrête le script 
            if(!$user) {
                die("L'utilisateur est introuvable.");
            }

            // Tableau définissant les role possibles pour un utilisateur:
            $user_roles = ['super-admin', 'admin', 'user'];

            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $data = [
                    'user_firstname' => valide_donnees($_POST['user_firstname'] ?? ''),
                    'user_lastname' => valide_donnees($_POST['user_lastname'] ?? ''),
                    'user_email' => valide_donnees($_POST['user_email'] ?? ''),
                    'user_login' => valide_donnees($_POST['user_login'] ?? ''),
                    'user_role' => $_POST['user_role'] ?? '',
                ];

                // Gestion du mot de passe si changement de celui-ci
                if (!empty($_POST['user_password'])) {

                    $data['user_password'] = password_hash(valide_donnees($_POST['user_password']), PASSWORD_DEFAULT);

                } else {
        
                    $data['user_password'] = $user['user_password'];
                }

                if ($this->validateUser($data)) {

                    // Mise à jour
                    $this->usersRepo->updateUser($id, $data);
                    header("Location: /index.php?page=users/index");
                    exit;
                } else {

                    // Si les données sont incorrectes, on prépare un message d'erreur à afficher dans la vue.
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }

                // On réaffiche les valeurs contenues en BDD 
                $firstname = $data['user_firstname'];
                $lastname = $data['user_lastname'];
                $email = $data['user_email'];
                $login =$data['user_login'];
                $role = $data['user_role'];
            } else {

                // Si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $firstname = $user['user_firstname'];
                $lastname = $user['user_lastname'];
                $email = $user['user_email'];
                $login =$user['user_login'];
                $role = $user['user_role'];
            }
            
            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/users/users_edit_form.php';   
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        // Vérifie que les champs ne sont pas vides et ne contiennent pas de caractères interdits
        private function validateUser(array $data) {
            
            return !empty($data['user_firstname'])
                 && !empty($data['user_lastname'])
                 && !empty($data['user_email'])
                 && !empty($data['user_login'])
                 && !empty($data['user_password'])

            // Les champs prénom et nom ne doivent contenir uniquement que des lettres, espaces, apostrophes ou tirets
                && preg_match("/^[A-Za-zÀ-ÿ '-]+$/", $data['user_firstname'])
                && preg_match("/^[A-Za-zÀ-ÿ '-]+$/", $data['user_lastname']);
        }
    }
<?php

// Controller pour la table Offer. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (OfferRepository)
// Contient la logique métier et contrôle le flux des données. 

require_once __DIR__ . '/../model/offer.php';           // Import du fichier gérant les requêtes SQL.
require_once __DIR__ . '/../traitement_form.php';       // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

class OfferController {
    private OfferRepository $offerRepo;     // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).
    
    // Constructeur permettant la connexion à la BDD.
    public function __construct(PDO $pdo) {

        // Instanciation du repository avec la connexion PDO passée en argument.
        $this->offerRepo = new OfferRepository($pdo);
    }

    // -------------- FONCTION AFFICHANT LA LISTE DE TOUTES LES OFFRES (page offer_index.php). --------------
    public function index() {

        // Récupération des de tri et de recherche depuis l'URL ou définition de valeur par défaut.
        $search = $_GET['search'] ?? '';        // Terme de recherche
        $sort = $_GET['sort'] ?? 'offer_name';    // Colonne de tri par défaut
        $order = $_GET['order'] ?? 'asc';       // Ordre de tri par défaut
        $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
        $offset = ($current_page - 1) * $results_per_page;

        //-------------- GESTION DE LA SUPPRESSION --------------

        // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_offer'], $_POST['offer_id'])) {

            $this->offerRepo->deleteOffer((int)$_POST['offer_id']);

            // Redirection vers la page index pour éviter le rechargement du formulaire.
            header("Location: /index.php?page=offer/index");
            exit;   // Stop le script.
        }

        // -------------- RECUPERATION DU TOTAL ET DES FACTURES AVEC FILTRE, TRI ET PAGINATION --------------
        
        // Récupère la liste des urgences avec le tri, la recherche et l'ordre.
        $total_results = $this->offerRepo->countAll($search);
        $offers = $this->offerRepo->getAll($sort, $order, $search, $results_per_page, $offset);

        // Définition des colonnes à afficher dans le tableau de la vue.
        $colonnes = [
            'offer_name' => "Nom",
            'offer_price' => "Prix (€)",
            'offer_date' => "Date de l'offre",
            'offer_context' => "Contexte",
            'offer_type' => "Type d'offre",
            'phone_line_number' => 'Ligne téléphonique',
            'provider_name' => "Opérateur"
        ];

        // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
        $triInfos = [];

        foreach($colonnes as $colonne => $label) {
            $newOrder = 'asc';
            $arrow = '';

            if ($sort === $colonne) {
                if($order === $colonne) {
                    $arrow = ' ▲';      // Flèche vers le haut = tri asc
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

        // Chargement de la vue correspondante (affichage de la page HTML)
        require __DIR__ . '/../views/offer/offer_index.php';
    }

    // -------------- FONCTION AFFICHANT LE DETAIL D'UNE OFFRE (page offer_detail.php). --------------
    public function detail(int $id) {

        // Récupération des informations d'une offre depuis la BDD.
        $offer = $this->offerRepo->getById($id);

        // Si aucune offre n'est trouvée, on renvoie une erreur 404.
        if (!$offer) {
            http_response_code(404);
            echo "<p>Offre introuvable.</p>";
            exit;
        }

        // Récupération des opérateurs pour les afficher sur la page de détail.
        $providers = $this->offerRepo->getProvidersByOfferId($id);
        $phone_lines = $this->offerRepo->getPhoneLinesByOfferId($id);

        // Chargement de la vue correspondante (affichage de la page HTML)
        require __DIR__ . '/../views/offer/offer_detail.php';
    }

    // -------------- FONCTION PERMETTANT L'AJOUT D'UNE OFFRE (page offer_form.php). --------------
    public function add() {

        // Si le formulaire a été soumis
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            //Nettoie et récupère les données du formulaire.
            $data = [
                'offer_name' => valide_donnees($_POST['offer_name'] ?? ""),
                'offer_price' => valide_donnees($_POST['offer_price'] ?? ""),
                'offer_date' => valide_donnees($_POST['offer_date'] ?? ""),
                'offer_context' => $_POST['offer_context'] ?? "",
                'offer_type' => $_POST['offer_type'] ?? "",
                'offer_phone_line_id' => isset($_POST['offer_phone_line_id']) ? (int) $_POST['offer_phone_line_id'] : null,
                'offer_provider_id' => isset($_POST['offer_provider_id']) ? (int) $_POST['offer_provider_id'] : null
            ];

            // Vérifie la validité des données
            if($this->validateOffer($data)) {
                // Ajoute l'offre en base de données
                $this->offerRepo->addOffer($data);

                // Redirection vers la liste des offres après ajout
                header("Location: /index.php?page=offer/index");
                exit;
            } else {
                // Si les données sont incorrectes on affiche un message d'erreur
                echo "<p>Les données sont erronées ou incomplètes.</p>";
            }
        }

        $phone_lines = $this->offerRepo->getAllPhoneLines();
        $providers = $this->offerRepo->getAllProviders();

        $offer_types = ['analogique', 'mobile', 'voip', 'adsl', 'fibre', 'numeris'];
        $offer_contexts = ['canut', 'sipperec', 'marché SFR', 'marché Orange', 'hors marché'];

        // Chargement de la vue correspondante (affichage de la page HTML)
        require __DIR__ . '/../views/offer/offer_form.php';
    }

    // -------------- FONCTION PERMETTANT LA MODFICATION D'UNE OFFRE (page offer_edit_form.php). --------------
    public function edit(int $id) {

        // Récupère l'offre correspondante à l'ID fourni.
        $offer = $this->offerRepo->getById($id);

        // Si aucune offre n'est trouvée, on arrête le script
        if(!$offer) {
            die('Offre introuvable.');
        }

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Nettoie et récupère les nouvelles valeurs saisies.
            $data = [
                'offer_name' => valide_donnees($_POST['offer_name'] ?? ""),
                'offer_price' => valide_donnees($_POST['offer_price'] ?? ""),
                'offer_date' => valide_donnees($_POST['offer_date'] ?? ""),
                'offer_context' => $_POST['offer_context'] ?? "",
                'offer_type' => $_POST['offer_type'] ?? "",
                'offer_phone_line_id' => isset($_POST['offer_phone_line_id']) ? (int) $_POST['offer_phone_line_id'] : null,
                'offer_provider_id' => isset($_POST['offer_provider_id']) ? (int) $_POST['offer_provider_id'] : null
            ];

            // Vérifie que les données sont valides avant mise à jour
            if ($this->validateOffer($data)) {

                // Mise à jour
                $this->offerRepo->updateOffer($id, $data);

                // Rédirection vers la liste après mise à jour
                header('Location: /index.php?page=offer/index');
                exit;
            } else {

                // Message d'erreur si les données sont incorrectes.
                echo "<p>Les données sont erronées ou incomplètes.</p>";
            }

            // On affiche les valeurs contenus en BDD
            $offer_name = $data['offer_name'];
            $offer_price = $data['offer_price'];
            $offer_date = $data['offer_date'];
            $offer_context = $data['offer_context'];
            $offer_type = $data['offer_type'];
            $offer_phone_line_id = $data['offer_phone_line_id'];
            $offer_provider_id = $data['offer_provider_id'];

        } else {

            // Si la page vient d'être chargée, on préremplit avec les données de la base.
            $offer_name = $offer['offer_name'];
            $offer_price = $offer['offer_price'];
            $offer_date = $offer['offer_date'];
            $offer_context = $offer['offer_context'];
            $offer_type = $offer['offer_type'];
            $offer_phone_line_id = $offer['offer_phone_line_id'];
            $offer_provider_id = $offer['offer_provider_id'];
        }

        $phone_lines = $this->offerRepo->getAllPhoneLines();
        $providers = $this->offerRepo->getAllProviders();

        $offer_types = ['analogique', 'mobile', 'voip', 'adsl', 'fibre', 'numeris'];
        $offer_contexts = ['canut', 'sipperec', 'marché SFR', 'marché Orange', 'hors marché'];

        // Chargement de la vue correspondante (affichage de la page HTML)
        require_once __DIR__ . '/../views/offer/offer_edit_form.php';
    }

    // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
    private function validateOffer(array $data): bool {

        // Valeurs autorisées
        $offer_types = ['analogique', 'mobile', 'voip', 'adsl', 'fibre', 'numeris'];
        $offer_contexts = ['canut', 'sipperec', 'marché SFR', 'marché Orange', 'hors marché'];

        // Vérifie les champs obligatoires
        if (empty($data['offer_name']) || empty($data['offer_price']) || empty($data['offer_date'])) {
            return false;
        }

        // Vérifie que le prix est un nombre positif
        if (!is_numeric($data['offer_price']) || $data['offer_price'] < 0) {
            return false;
        }

        // Vérifie que la date est au format YYYY-MM-DD
        $date = DateTime::createFromFormat('Y-m-d', $data['offer_date']);
        if (!$date || $date->format('Y-m-d') !== $data['offer_date']) {
            return false;
        }

        // Vérifie que le type et le contexte sont valides
        if (!in_array($data['offer_type'], $offer_types, true)) {
            return false;
        }

        if (!in_array($data['offer_context'], $offer_contexts, true)) {
            return false;
        }

        return true;
    }
}
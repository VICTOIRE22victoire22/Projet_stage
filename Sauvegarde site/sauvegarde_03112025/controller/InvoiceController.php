<?php

// Controller pour la table Invoice. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (InvoiceRepository)
// Contient la logique métier et contrôle le flux des données.

require_once __DIR__ . '/../model/invoice.php';     // Import du fichier gérant les requêtes SQL.
require_once __DIR__ . '/../traitement_form.php';       // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

class InvoiceController {
    private InvoiceRepository $invoiceRepo;     // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).
    
    // Constructeur permettant la connexion à la BDD.
    public function __construct(PDO $pdo) {

        // Instanciation du repository avec la connexion PDO passée en argument.
        $this->invoiceRepo = new InvoiceRepository($pdo);
    }

    // -------------- FONCTION AFFICHANT LA LISTE DE TOUTES LES FACTURES (page invoice_index.php). --------------
    public function index() {

        // Récupération des de tri et de recherche depuis l'URL ou définition de valeur par défaut.
        $search = $_GET['search'] ?? '';        // Terme de recherche
        $sort = $_GET['sort'] ?? 'invoice_number';    // Colonne de tri par défaut
        $order = $_GET['order'] ?? 'asc';       // Ordre de tri par défaut
        $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
        $offset = ($current_page - 1) * $results_per_page;

        //-------------- GESTION DE LA SUPPRESSION --------------

        // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_invoice'], $_POST['invoice_id'])) {

            $this->invoiceRepo->deleteInvoice((int)$_POST['invoice_id']);

            // Redirection vers la page index pour éviter le rechargement du formulaire.
            header("Location: /index.php?page=invoice/index");
            exit;   // Stop le script.
        }

        // -------------- RECUPERATION DU TOTAL ET DES FACTURES AVEC FILTRE, TRI ET PAGINATION --------------

        // Récupère la liste des urgences avec le tri, la recherche et l'ordre.
        $total_results = $this->invoiceRepo->countAll($search);
        $invoices = $this->invoiceRepo->getAll($sort, $order, $search, $results_per_page, $offset);

        // Définition des colonnes à afficher dans le tableau de la vue.
        $colonnes = [
            'invoice_number' => 'N° de facture',
            'invoice_date' => 'Date',
            'invoice_amount' => 'Montant (€)',
            'invoice_status' => 'Statut',
            'invoice_account_number' => 'N° de compte',
            'invoice_sub_account_number' => 'N° de sous-compte',
            'provider_name' => 'Opérateur'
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
        require __DIR__ . '/../views/invoice/invoice_index.php';
    }

    // -------------- FONCTION AFFICHANT LE DETAIL D'UNE FACTURE (page invoice_detail.php). --------------
    public function detail (int $id) {

        // Récupération des informations d'un bâtiment depuis la BDD.
        $invoice = $this->invoiceRepo->getById($id);

        // Si aucune facture n'est trouvée, on renvoie une erreur 404.
        if(!$invoice) {
            http_response_code(404);
            echo "<p>Facture introuvable.</p>";
            exit;
        }

        // Chargement de la vue correspondante (affichage de la page HTML)
        require __DIR__ . '/../views/invoice/invoice_detail.php';
    }

    // -------------- FONCTION PERMETTANT L'AJOUT D'UNE FACTURE (page invoice_form.php). --------------
    public function add() {

        // Récupération des opérateurs
        $providers = $this->invoiceRepo->getAllProviders();

        // Tableau définissant les statuts possible pour les factures
        $statuses = ['Acquittée', 'En attente', 'Refusée'];

        // Si le formulaire a été soumis
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Nettoie et récupère les données du formulaire.
            $data = [
                'invoice_number' => valide_donnees($_POST['invoice_number'] ?? ""),
                'invoice_date' => valide_donnees($_POST['invoice_date'] ?? ""),
                'invoice_amount' => valide_donnees($_POST['invoice_amount'] ?? ""),
                'invoice_account_number' => valide_donnees($_POST['invoice_account_number'] ?? ""),
                'invoice_sub_account_number' => valide_donnees($_POST['invoice_sub_account_number'] ?? ""),
                'invoice_status' => $_POST['invoice_status'] ?? "",
                'invoice_provider_id' => $_POST['invoice_provider_id']
            ];

            // Vérifie la validité des données 
            if($this->validateInvoice($data)) {
                
                // Ajoute en base de données
                $this->invoiceRepo->addInvoice($data);

                // Redirection vers la liste des factures après ajout.
                header("Location: /index.php?page=invoice/index");
                exit;
            } else {
                // Si les données sont incorrectes, on affiche un message d'erreur
                echo "Les données sont erronnées ou incomplètes.";
            }
        }

        // Chargement de la vue correspondante (affichage de la page HTML)
        require __DIR__ . '/../views/invoice/invoice_form.php';
    }

    // -------------- FONCTION PERMETTANT LA MODFICATION D'UNE FACTURE (page invoice_edit_form.php). --------------
    public function edit(int $id) {

        // Récupère la facture correspondante à l'ID fourni.
        $invoice = $this->invoiceRepo->getById($id);
        $providers = $this->invoiceRepo->getAllProviders();

        // Tableau définissant les statuts possible pour les factures
        $statuses = ['Acquittée', 'En attente', 'Refusée'];

        // Si aucune facture n'est trouvée, on arrête le script
        if(!$invoice) {
            die("Facture introuvable.");
        }

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Vérifie et récupère les nouvelles valeurs saisies.
            $data = [
                'invoice_number' => valide_donnees($_POST['invoice_number'] ?? ""),
                'invoice_date' => valide_donnees($_POST['invoice_date'] ?? ""),
                'invoice_amount' => valide_donnees($_POST['invoice_amount'] ?? ""),
                'invoice_account_number' => valide_donnees($_POST['invoice_account_number'] ?? ""),
                'invoice_sub_account_number' => valide_donnees($_POST['invoice_sub_account_number'] ?? ""),
                'invoice_status' => $_POST['invoice_status'] ?? "",
                'invoice_provider_id' => $_POST['invoice_provider_id'] 
            ];

            // Vérifie que les données sont valides avant mise à jour
            if($this->validateInvoice($data)) {

                // Mis à jour
                $this->invoiceRepo->updateInvoice($id, $data);

                // Redirection vers la liste des urgences après modification
                header('Location: /index.php?page=invoice/index');
                exit;
            } else {

                // Message d'erreur si les données sont incorrectes.
                echo "<p>Les données sont erronées ou incomplètes.</p>";
            }

            // On affiche les valeurs contenus en BDD.
            $number = $data['invocie_number'];
            $date = $data['invoice_date'];
            $amount = $data['invocie_amount'];
            $account_number = $data['invoice_account_number'];
            $sub_account_number = $data['invoice_sub_account_number'];
            $status = $data['invoice_status'];
            $provider_id = $data['invoice_provider_id'];

        } else {
            // Si la page vient d'être chargée, on préremplit avec les données de la base.
            $number = $invoice['invoice_number'];
            $date = $invoice['invoice_date'];
            $amount = $invoice['invoice_amount'];
            $account_number = $invoice['invoice_account_number'];
            $sub_account_number = $invoice['invoice_sub_account_number'];
            $status = $invoice['invoice_status'];
            $provider_id = $invoice['invoice_provider_id'];
        }

        // chargement de la vue correspondante (affichage de la page HTML)
        require __DIR__ . '/../views/invoice/invoice_edit_form.php';
    }

    // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
    private function validateInvoice(array $data): bool {

        return !empty($data['invoice_number'])
               && !empty($data['invoice_date'])
               && !empty($data['invoice_amount'])
               && !empty($data['invoice_account_number'])
               && !empty($data['invoice_status'])
               && !empty($data['invoice_provider_id']);
    }
}
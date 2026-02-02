<?php

    // Controller pour la table Phone. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (SdaNumberRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/sda_number.php';       // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';       // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

    class SdaNumberController {
        private SdaNumberRepository $sdaRepo;       // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettan la connexion à la BDD
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec conenxion PDO passée en argument
            $this->sdaRepo = new SdaNumberRepository($pdo);
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN NUMERO SDA (page sda_number_form.php). --------------
        public function add() {

            // Récupération de la ligne téléphonique à partir de laquelle on a cliqué sur ajouter un numéro sda.
            $selected_phone_line_id = $_GET['sda_phone_line_id'] ?? null;

            // Récupération des lignes téléphoniques
            $phone_lines = $this->sdaRepo->getAllPhoneLines();

            // On ne fait la requête que si un ID est bien fourni
            if ($selected_phone_line_id) {

                    $selected_phone_line = $this->sdaRepo->getSelectedPhoneLine($selected_phone_line_id);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $data = [
                    'sda_number' => valide_donnees($_POST['sda_number'] ?? ''),
                    'sda_phone_line_id' => (int)$_POST['sda_phone_line_id']
                ];

                if ($this->validateSda($data)) {

                    $this->sdaRepo->addSdaNumber($data);
                    header("Location: /index.php?page=phone_line/detail&id=" . $data['sda_phone_line_id']);
                    exit;
                } else {
                    echo "<p>Les données sont erronnées ou incomplètes.</p>";
                }
            }

            require __DIR__ . '/../views/sda_number/sda_number_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UN NUMERO SDA (page sda_number_edit_form.php). --------------
        public function edit(int $id) {

            $sda = $this->sdaRepo->getById($id);

            if (!$sda) {
                http_response_code(404);
                echo "<p>Numéro SDA introuvable.</p>";
                exit;
            }

            // Récupération des lignes téléphoniques pour les afficher dans un select
            $phone_lines = $this->sdaRepo->geTAllPhoneLines();

            // Récupération de la ligne actuellement associée au numéro sda
            $sda_number_phone_line_id = $sda['sda_phone_line_id'];
            $selected_phone_line_id = $sda_number_phone_line_id;

            // Valeur du numéro sda actuel
            $sda_number_value = $sda['sda_number'];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $data = [
                    'sda_number' => valide_donnees($_POST['sda_number'] ?? ''),
                    'sda_phone_line_id' => (int)$_POST['sda_phone_line_id']
                ];

                if ($this->validateSda($data)) {

                    $this->sdaRepo->updateSdaNumber($id, $data);

                    header("Location: /index.php?page=phone_line/detail&id=" . $data['sda_phone_line_id']);
                    exit;
                } else {
                    echo "<p>Les données sont erronnées ou incomplètes.</p>";
                }
            }

            require __DIR__ . '/../views/sda_number/sda_number_edit_form.php';
        }

        // -------------- FONCTION PERMETTANT LA SUPPRESSION D'UN NUMERO SDA --------------
        public function delete() {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sda_id'], $_POST['sda_phone_line_id'])) {

                $this->sdaRepo->deleteSdaNumber((int)$_POST['sda_id']);
                
                // Redirection pour éviter le rechargement du formulaire
                header("Location: /index.php?page=phone_line/detail&id=" . (int)$_POST['sda_phone_line_id']);
                exit;
            }
        }

         // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
         public function validateSda(array $data): bool {

            return !empty($data['sda_number'])
                && !empty($data['sda_phone_line_id']);
         }


    }
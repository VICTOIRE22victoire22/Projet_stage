Création d'un controller MVC PHP

1. Créer le fichier du Controller
 
 * Dossier: controller/
 * Nom: nomcontroller.php (ex: agentcontroller.php)
 
 * Structure de base :
 
 " <?php
require_once __DIR__ . '/../model/NomRepository.php';

class NomController {

    private $repository;

    public function __construct() {
        $this->repository = new NomRepository();
    }

    public function index() {
        $items = $this->repository->getAll();
        require __DIR__ . '/../views/nom/nom_index.php';
    }

    public function show($id) {
        $item = $this->repository->getById($id);
        require __DIR__ . '/../views/nom/nom_detail.php';
    }

    public function create() {
        require __DIR__ . '/../views/nom/nom_form.php';
    }

    public function store($data) {
        $this->repository->create($data);
        header('Location: index.php?controller=nom&action=index');
    }

    public function edit($id) {
        $item = $this->repository->getById($id);
        require __DIR__ . '/../views/nom/nom_edit_form.php';
    }

    public function update($id, $data) {
        $this->repository->update($id, $data);
        header('Location: index.php?controller=nom&action=index');
    }

    public function delete($id) {
        $this->repository->delete($id);
        header('Location: index.php?controller=nom&action=index');
    }
}
?> "

2. Définir les routes/liens

Exemple de synthaxe :

<!-- <a href="index.php?controller=nom&action=edit&id=<?= $item['id'] ?>">Modifier</a>
<a href="index.php?controller=nom&action=delete&id=<?= $item['id'] ?>">Supprimer</a>
<a href="index.php?controller=nom&action=create">Ajouter</a> -->


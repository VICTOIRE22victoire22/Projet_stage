public function index()
{
    global $pdo;

    $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $current_page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $offset = ($current_page - 1) * $results_per_page;

    $stmt_total = $pdo->query("SELECT COUNT(*) FROM site");
    $total_results = $stmt_total->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM site LIMIT :offset, :limit");
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $results_per_page, PDO::PARAM_INT);
    $stmt->execute();
    $sites = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require __DIR__ . '/../views/site/site_index.php';
}

<?php
/**
 * Fichier central de pagination.
 * 
 * À inclure dans n’importe quelle page qui liste des résultats.
 * 
 * Variables attendues :
 *   - $total_results : nombre total de lignes trouvées
 *   - $base_url : URL de base de la page (ex : "index.php?page=agent/agent_index")
 */

// Valeurs par défaut
$total_results = $total_results ?? 0;
$results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
$base_url = $base_url ?? $_SERVER['PHP_SELF'];

if ($results_per_page <= 0) $results_per_page = 10;
if ($current_page <= 0) $current_page = 1;

// Calcul de la pagination
$total_pages = max(1, ceil($total_results / $results_per_page));
$current_page = min($current_page, $total_pages);
$offset = ($current_page - 1) * $results_per_page;

// --- AFFICHAGE ---
?>
<div class="pagination-container">

    <!-- Sélecteur du nombre de résultats -->
    <form method="get" action="<?php echo htmlspecialchars($base_url); ?>" class="pagination-form">
        <?php
        // Garder les autres paramètres existants
        foreach ($_GET as $key => $value) {
            if (!in_array($key, ['limit', 'page_number'])) {
                echo "<input type='hidden' name='" . htmlspecialchars($key) . "' value='" . htmlspecialchars($value) . "'>";
            }
        }
        ?>
        <label for="limit">Résultats par page :</label>
        <select name="limit" id="limit" onchange="this.form.submit()">
            <?php foreach ([10, 20, 50, 100] as $option): ?>
                <option value="<?php echo $option; ?>" <?php echo ($results_per_page == $option) ? 'selected' : ''; ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- Liens de pagination -->
    <div class="pagination-links">
        <?php if ($current_page > 1): ?>
            <a href="<?php echo $base_url . '&page_number=' . ($current_page - 1) . '&limit=' . $results_per_page; ?>">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?php echo $base_url . '&page_number=' . $i . '&limit=' . $results_per_page; ?>"
               class="<?php echo ($i == $current_page) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="<?php echo $base_url . '&page_number=' . ($current_page + 1) . '&limit=' . $results_per_page; ?>">&raquo;</a>
        <?php endif; ?>
    </div>
</div>

<style>
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 15px 0;
}

.pagination-links a {
    padding: 5px 8px;
    margin: 0 2px;
    border: 1px solid #ccc;
    text-decoration: none;
    color: #333;
}

.pagination-links a.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.pagination-form label {
    margin-right: 5px;
}
</style>


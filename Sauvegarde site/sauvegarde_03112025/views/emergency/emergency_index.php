<!--
    Code HTML permettant d'afficher la liste complètes de toutes les urgences contenues en base de données.
    Ici pas d'en-tête HTML car cette vue s'affiche dynamiquement directement dans le fichier index.php qui la contient déjà.
    Le PHP permet d'afficher dynamiquement l'ensemble des données contenues en base et de faire fonction la barre de recherche, la pagination, 
    ainsi que que le filtrage sur la première colonne.
    Cette page permet également d'accéder à un CRUD (Create, Read, Update, Delete) complet pour l'entité depuis la colonne d'actions et le lien d'ajout.
-->

<h2 class="title">
    <svg class="icon" width="32" height="32" viewBox="0 0 24 24">
        <path fill="#030303" fill-rule="evenodd" d="M19 2v3h3v4h-3v3h-4V9h-3V5h3V2zm-7.59 13.22l-1.442 2.416a14.3 14.3 0 0 1-3.637-3.637l2.416-1.442l-1.879-6.575l-5.848.7l.051.937a16.2 16.2 0 0 0 2.078 7.089a16.2 16.2 0 0 0 2.643 3.467a16.2 16.2 0 0 0 3.467 2.642a16.2 16.2 0 0 0 7.089 2.078l.936.052l.701-5.848l-6.575-1.88Z" clip-rule="evenodd"/>
    </svg>
    URGENCES
</h2>

<a href="/index.php?<?= http_build_query(['page' => 'emergency/add','limit' => $results_per_page ?? 10,'search' => $search ?? '','sort' => $sort ?? 'emergency_phone_line','order' => $order ?? 'asc','page_number' => $current_page ?? 1,]) ?>" class="btn-plus">
    <svg width="25" height="25" viewBox="0 0 56 56">
        <path fill="#c9caca" d="M10.785 20.723c0-6.657 3.516-10.102 10.195-10.102h21.047v-.586c0-4.828-2.46-7.265-7.36-7.265H9.638c-4.899 0-7.36 2.437-7.36 7.265v24.656c0 4.852 2.461 7.266 7.36 7.266h1.148Zm10.57 32.508h25.032c4.875 0 7.336-2.415 7.336-7.243V21.074c0-4.828-2.461-7.265-7.336-7.265H21.356c-4.922 0-7.36 2.437-7.36 7.265v24.914c0 4.828 2.438 7.243 7.36 7.243m12.563-9.165c-1.078 0-1.945-.867-1.945-2.039v-6.515h-6.586c-1.078 0-2.063-.938-2.063-2.016c0-1.031.985-1.992 2.063-1.992h6.586v-6.492c0-1.149.867-2.016 1.945-2.016s1.922.867 1.922 2.016v6.492h6.375c1.195 0 2.18.914 2.18 1.992c0 1.102-.985 2.016-2.18 2.016H35.84v6.515c0 1.172-.844 2.04-1.922 2.04"/>
    </svg>
    &nbsp Ajouter une urgence
</a>

<?php if (count($emergencies) > 0): ?>

    <form method="GET" action="/index.php" class="search-form">
        <input type="hidden" name="page" value="emergency/index">
        <input type="text" name="search" placeholder="Rechercher une urgence..." value="<?= htmlspecialchars($search ?? '') ?>" />
        <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
        <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">
        <button type="submit">Rechercher</button>
    </form>
    <table>
        <thead>
            <tr>
                <!-- Boucle affichant le nom des colonnes -->
                <?php foreach ($colonnes as $colonne => $label): ?>
                    <?php
                        // Détermine la flêche et le nouvel ordre de tri
                        $newOrder = ($sort === $colonne && $order === 'asc') ? 'desc' : 'asc';
                        $arrow = '';
                        if ($sort === $colonne) {
                            $arrow = $order === 'asc' ? ' ▲' : ' ▼';
                        }

                        // Construit l'URL du tri
                        $url = '/index.php?page=agent/index&sort=' . urlencode($colonne)
                                . '&order=' . urlencode($newOrder)
                                . '&search=' . urlencode($search ?? '');

                                // Conserve les paramètres existants dans l'URL
                                $params = $_GET;
                                $params['sort'] = $colonne;
                                $params['order'] = $newOrder;
                                $url = '?' . http_build_query($params);
                            ?>
                        <th>
                             <a href="<?= htmlspecialchars($url) ?>" class="sortable-header">
                                <span><?= htmlspecialchars($label) ?></span>
                                <span class="arrow-white"><?= $arrow ?></span>
                            </a>
                        </th>

                <?php endforeach; ?>
                    <th colspan="3">Actions</th>
            </tr>
        </thead>
        <tbody>
          <?php foreach ($emergencies as $emergency): ?>
            <tr>
                <?php foreach (array_keys($colonnes) as $colonne): ?>
                    <td data-label="<?= htmlspecialchars($colonnes[$colonne]) ?>"><?= $emergency[$colonne] ?></td>
                <?php endforeach; ?>
                <td>
                    <a href="/index.php?page=emergency/detail&id=<?=$emergency['emergency_id'] ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24">
                            <path fill="#030303" d="m19.3 8.9l3.2 3.2l-1.4 1.4l-3.2-3.2q-.525.3-1.125.5T15.5 11q-1.875 0-3.187-1.312T11 6.5t1.313-3.187T15.5 2t3.188 1.313T20 6.5q0 .675-.2 1.275T19.3 8.9m-3.8.1q1.05 0 1.775-.725T18 6.5t-.725-1.775T15.5 4t-1.775.725T13 6.5t.725 1.775T15.5 9M4 22q-.825 0-1.412-.587T2 20V6q0-.825.588-1.412T4 4h5.5q-.275.625-.375 1.288t-.1 1.312q0 2.725 1.925 4.55t4.575 1.825q.475 0 .95-.063t.975-.212L20 15.25V20q0 .825-.587 1.413T18 22z"/>
                        </svg>
                    </a>
                </td>
                <td>
                    <a href="/index.php?page=emergency/edit&id=<?=$emergency['emergency_id'] ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24">
                            <path fill="#030303" d="M9 15v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zm10.6-9.2l1.425-1.4l-1.4-1.4L18.2 4.4zM5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925L7 9.925V17h7.05L21 10.05V19q0 .825-.587 1.413T19 21z"/>
                        </svg>
                    </a>
                </td>

                <td>
                    <form method="POST" action="/index.php?page=emergency/index">
                        <input type="hidden" name="emergency_id" value="<?= htmlspecialchars($emergency['emergency_id']) ?>">
                        <button type="submit" name="delete_emergency" class="btn-delete" style="border:none; background:none; cursor:pointer; vertical-align: middle; position: relative; top: 9px;"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette urgence ?');">
                            <!-- icône corbeille -->
                            <svg width="24" height="24" viewBox="0 0 24 24">
                                <path fill="#030303" d="M4 8h16v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1zm3-3V3a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v2h5v2H2V5zm2-1v1h6V4zm0 8v6h2v-6zm4 0v6h2v-6z"/>
                            </svg>
                        </button>
                    </form>
                </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
    </table>

<?php
    require_once __DIR__ . '/../../includes/pagination.php';
?>

<?php else: ?>
    <p>Aucune urgence trouvée en base de données.</p>
<?php endif; ?>
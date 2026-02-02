<h2>Liste des agents</h2>

<table>
    <tr><th>Nom</th><th>Prénom</th><th>Téléphone</th></tr>
    <?php foreach ($agents as $agent): ?>
        <tr>
            <td><?= htmlspecialchars($agent['nom']); ?></td>
            <td><?= htmlspecialchars($agent['prenom']); ?></td>
            <td><?= htmlspecialchars($agent['telephone']); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
// Inclure la pagination centralisée
$base_url = "index.php?page=agent/agent_index";
require __DIR__ . '/../../includes/pagination.php';
?>

<!-- Même procédé pour : views/site/site_index.php

                         views/agent/agent.php

                         views/site/site.php  -->
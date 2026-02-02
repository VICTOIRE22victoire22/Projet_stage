
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du site</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail du site</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Nom du site:</th>
                    <th class="label">Bâtiment:</th>
                </tr>
            </thead>  
            <tbody>
                <tr>
                    <td class="value"><?=$site['site_name']?></td>
                    <td class="value">
                        <?php if (empty($buildings)): ?>
                            Aucun bâtiment associé.
                        <?php else: ?>
                            <ul class='building-list'>
                                <?php foreach ($buildings as $building): ?>
                                    <li><?= htmlspecialchars($building['building_name']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=site/index">
            Retour à la liste des sites
        </a>
    </p>
</body>
</html>
<!-- 
    Code HTML permettant d'afficher la page de détail d'un agent.
    Les variables PHP insérées dans les balises <td> permettent d'afficher dynamiquement les informations contenues en base de données.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail de l'agent</title>
    <link rel="stylesheet" href="/../../css/style.css"/>
    <link rel="stylesheet" href="/../../css/detail.css"/>

</head>
<body>
    <h1 class='detail_title'>Détail d'un agent</h1>

    <section>
        <table class="table_detail">
            <thead>
                <tr>
                    <th class="label">Prénom:</th>
                    <th class="label">Nom:</th>
                    <th class="label">Service:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value table_detail-info"><?=htmlspecialchars($agent['agent_firstname'])?></td>
                    <td class="value table_detail-info"><?=htmlspecialchars($agent['agent_lastname'])?></td>
                    <td class="value table_detail-info"><?=htmlspecialchars($agent['agent_service'])?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p class="return_link">
        <a href="/index.php?page=agent/index" class="return_link-detail">
            Retour à la liste des agents
        </a>
    </p>
</body>
</html>
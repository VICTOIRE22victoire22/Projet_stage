
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail de l' utilisateur</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail d'un utilisateur</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Prénom:</th>
                    <th class="label">Nom:</th>
                    <th class="label">Adresse mail:</th>
                    <th class="label">Identifiant:</th>
                    <th class="label">Rôle de l'utilisateur:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$user['user_firstname']?></td>
                    <td class="value"><?=$user['user_lastname']?></td>
                    <td class="value"><?=$user['user_email']?></td>
                    <td class="value"><?=$user['user_login']?></td>
                    <td class="value"><?=$user['user_role']?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=users/index">
            Retour à la liste des utilisateurs
        </a>
    </p>
</body>
</html>
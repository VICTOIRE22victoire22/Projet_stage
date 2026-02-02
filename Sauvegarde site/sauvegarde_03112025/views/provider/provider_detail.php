
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail de l'opérateur</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail d'un opérateur</h1>

    <table>
        <thead>
            <tr>
                <th class="label">Nom de l'opérateur:</th>
                <th class="label">Offres associées à l'opérateur :</th>
                <th class="label">Factures associées à l'opérateur :</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="value"><?=$provider['provider_name']?></td>
                <td class="value">
                    <?php if (empty($offers)): ?>
                        Aucune offre associée.
                    <?php else: ?>
                        <ul class="offer-list">
                            <?php foreach ($offers as $offer): ?>
                                <li>
                                    <a href="/index.php?page=offer/detail&id=<?= urlencode($offer['offer_id']) ?>">
                                        <?= htmlspecialchars($offer['offer_name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </td>
                <td class="value">
                    <?php if (empty($invoices)): ?>
                        Aucune facture associée.
                    <?php else: ?>
                        <ul class="invoice-list">
                            <?php foreach ($invoices as $invoice): ?>
                                <li>
                                    <a href="/index.php?page=invoice/detail&id=<?= urlencode($invoice['invoice_id']) ?>">
                                        <?= htmlspecialchars($invoice['invoice_number']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
     <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=provider/index">
            Retour à la liste des opérateurs
        </a>
    </p>
</body>
</html>
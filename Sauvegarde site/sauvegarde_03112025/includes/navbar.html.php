<?php
// Définition de la base URL du projet
$base_url = '/'; 

// Récupération du type courant depuis l'URL pour le lien actif
$current_type = $_GET['type'] ?? '';
?>

<nav class="navbar fixed-top">
    <ul class="dropdownmenu">
        <li><a href="<?= $base_url ?>index.php" class="nav_link">ACCUEIL</a></li>

        <li>
            <span>INFRASTRUCTURES</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=site/index" class="nav_link">Sites</a></li>
                <li><a href="<?= $base_url ?>index.php?page=building/index" class="nav_link">Bâtiments</a></li>
            </ul>
        </li>

        <li>
            <span>FINANCES</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=invoice/index" class="nav_link">Factures</a></li>
                <li><a href="<?= $base_url ?>index.php?page=offer/index" class="nav_link">Offres</a></li>
                <li><a href="<?= $base_url ?>index.php?page=provider/index" class="nav_link">Opérateurs</a></li>
            </ul>
        </li>

        <li>
            <span>ADMINISTRATION</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=users/index" class="nav_link">Utilisateurs</a></li>
                <li><a href="<?= $base_url ?>index.php?page=agent/index" class="nav_link">Agents</a></li>
            </ul>
        </li>

        <li>
            <span>MATERIEL</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=phone/index" class="nav_link">Téléphones fixes</a></li>
                <li><a href="<?= $base_url ?>index.php?page=mobile/index" class="nav_link">Téléphones mobiles</a></li>
                <?php
                $equipments_types = [
                    'box' => 'Box',
                    'routeur' => 'Routeur',
                    'transmetteur' => 'Transmetteur'
                ];

                foreach ($equipments_types as $type_key => $type_label) {
                    $active_class = ($current_type === $type_key) ? 'active' : '';
                    echo '<li><a href="'.$base_url.'index.php?page=equipment/index&type='.$type_key.'" class="nav_link '.$active_class.'">'.$type_label.'</a></li>';
                }
                ?>
                <li><a href="<?= $base_url ?>index.php?page=pabx/index" class="nav_link">PABX</a></li>
            </ul>
        </li>
        <li>
            <span>LIGNES</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=phone_line/index" class="nav_link">Lignes téléphoniques</a></li>
                <li><a href="<?= $base_url ?>index.php?page=emergency/index" class="nav_link">Urgences</a></li>
            </ul>
        </li>
        <li><a href="<?= $base_url ?>logout.php"class="nav_link">SE DECONNECTER</a></li>
    </ul>
</nav>

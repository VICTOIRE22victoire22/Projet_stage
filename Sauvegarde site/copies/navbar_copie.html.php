<?php

    // Définition de la base URL du projet
    $base_url = '/'; 

    // Récupération du type courant depuis l'URL pour le lien actif
    $current_type = $_GET['type'] ?? '';
?>

<nav class='navbar fixed-top'>
    <ul class="dropdownmenu">
        <li><a href="<?= $base_url ?>index.php" class="nav_link">ACCUEIL</a></li>
        <li>
            <span>INFRASTRUCTURES</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=site/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M17.5 19h1v-2.5H21v-1h-2.5V13h-1v2.5H15v1h2.5zm.5 2q-2.075 0-3.537-1.463T13 16t1.463-3.537T18 11t3.538 1.463T23 16t-1.463 3.538T18 21M4 19V7l8-6l8 6v2.3q-.5-.15-1-.225T18 9q-2.925 0-4.962 2.038T11 16q0 .8.163 1.55t.512 1.45z"/></svg>Sites</a></li>
                <li><a href="<?= $base_url ?>index.php?page=building/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M1 11v10h5v-6h4v6h5V11L8 6z"/><path fill="#030303" d="M10 3v1.97l7 5V11h2v2h-2v2h2v2h-2v4h6V3zm9 6h-2V7h2z"/></svg>Bâtiments</a></li>
            </ul>
        </li>
        <li>
            <span>FINANCES</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=invoice/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M17 2H2v15h2V4h13zm4 20l-2.5-1.68L16 22l-2.5-1.68L11 22l-2.5-1.68L6 22V6h15zM10 10v2h7v-2zm5 4h-5v2h5z"/></svg>Factures</a></li>
                <li><a href="<?= $base_url ?>index.php?page=offer/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 48 48">
        <g fill="none" stroke="#030303" stroke-linecap="round" stroke-linejoin="round" stroke-width="4">
            <path fill="#030303" d="m6 12l36 4v24L6 36z"/><path d="M38 15.555V8L6 12"/>
        </g></svg>Offres</a></li>
                <li><a href="<?= $base_url ?>index.php?page=provider/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 26 26"><g fill="none"><defs><mask id="SVG9qvp5cSj"><path fill="#fff" d="M0 0h26v26H0z"/><g fill="#000" fill-rule="evenodd" clip-rule="evenodd"><path d="M7.236 13.055a4.95 4.95 0 0 0-.832 2.748v.697a1 1 0 0 1-2 0v-.697c0-1.373.406-2.715 1.168-3.858zM9.207 12c-.792 0-1.532.396-1.971 1.055l-1.664-1.11A4.37 4.37 0 0 1 9.207 10h.197a1 1 0 0 1 0 2zm2.211 1.055c.543.813.832 1.77.832 2.748v.697a1 1 0 0 0 2 0v-.697a6.96 6.96 0 0 0-1.168-3.858z"/><path d="M9.447 12c.792 0 1.532.396 1.971 1.055l1.664-1.11A4.37 4.37 0 0 0 9.447 10H9.25a1 1 0 0 0 0 2z"/><path d="M9.25 9.25a1.25 1.25 0 1 0 0-2.5a1.25 1.25 0 0 0 0 2.5m0 2a3.25 3.25 0 1 0 0-6.5a3.25 3.25 0 0 0 0 6.5m5.236 5.055a4.95 4.95 0 0 0-.832 2.748v.697a1 1 0 0 1-2 0v-.697c0-1.373.406-2.715 1.168-3.858zm1.971-1.055c-.792 0-1.532.396-1.971 1.055l-1.664-1.11a4.37 4.37 0 0 1 3.635-1.945h.197a1 1 0 0 1 0 2zm2.211 1.055c.543.813.832 1.77.832 2.748v.697a1 1 0 0 0 2 0v-.697a6.96 6.96 0 0 0-1.168-3.858z"/><path d="M16.697 15.25c.792 0 1.532.396 1.971 1.055l1.664-1.11a4.37 4.37 0 0 0-3.635-1.945H16.5a1 1 0 1 0 0 2z"/><path d="M16.5 12.5a1.25 1.25 0 1 0 0-2.5a1.25 1.25 0 0 0 0 2.5m0 2a3.25 3.25 0 1 0 0-6.5a3.25 3.25 0 0 0 0 6.5"/></g></mask></defs><circle cx="13" cy="13" r="13" fill="#030303" mask="url(#SVG9qvp5cSj)"/></g></svg>Opérateurs</a></li>
            </ul>
        </li>
        <li>
            <span>ADMINISTRATION</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=users/users_index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0a4.125 4.125 0 0 1-8.25 0m9.75 2.25a3.375 3.375 0 1 1 6.75 0a3.375 3.375 0 0 1-6.75 0M1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63a13.07 13.07 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63zm15.75.003l-.001.144a2.25 2.25 0 0 1-.233.96q.302.018.609.018c1.596 0 3.107-.37 4.451-1.029a.75.75 0 0 0 .42-.642l.004-.204a4.875 4.875 0 0 0-6.961-4.407a8.6 8.6 0 0 1 1.71 5.157z"/></svg>Utilisateurs</a></li>
                <li><a href="<?= $base_url ?>index.php?page=agent/index" class="nav_link"> <svg class="icon" width="24" height="24" viewBox="0 0 20 20"><g fill="#030303" fill-rule="evenodd" clip-rule="evenodd"><path d="M4.236 10.055a4.95 4.95 0 0 0-.832 2.748v.697a1 1 0 0 1-2 0v-.697c0-1.373.406-2.715 1.168-3.858z"/><path d="M6.207 9c-.792 0-1.532.396-1.971 1.055l-1.664-1.11A4.37 4.37 0 0 1 6.207 7h.197a1 1 0 0 1 0 2zm2.211 1.055c.543.813.832 1.77.832 2.748v.697a1 1 0 0 0 2 0v-.697a6.96 6.96 0 0 0-1.168-3.858z"/><path d="M6.447 9c.792 0 1.532.396 1.971 1.055l1.664-1.11A4.37 4.37 0 0 0 6.447 7H6.25a1 1 0 0 0 0 2z"/><path d="M6.25 6.25a1.25 1.25 0 1 0 0-2.5a1.25 1.25 0 0 0 0 2.5m0 2a3.25 3.25 0 1 0 0-6.5a3.25 3.25 0 0 0 0 6.5m5.236 5.055a4.95 4.95 0 0 0-.832 2.748v.697a1 1 0 0 1-2 0v-.697c0-1.373.406-2.715 1.168-3.858zm1.971-1.055c-.792 0-1.532.396-1.971 1.055l-1.664-1.11a4.37 4.37 0 0 1 3.635-1.945h.197a1 1 0 0 1 0 2zm2.211 1.055c.543.813.832 1.77.832 2.748v.697a1 1 0 0 0 2 0v-.697a6.96 6.96 0 0 0-1.168-3.858z"/><path d="M13.697 12.25c.792 0 1.532.396 1.971 1.055l1.664-1.11a4.37 4.37 0 0 0-3.635-1.945H13.5a1 1 0 1 0 0 2z"/><path d="M13.5 9.5a1.25 1.25 0 1 0 0-2.5a1.25 1.25 0 0 0 0 2.5m0 2a3.25 3.25 0 1 0 0-6.5a3.25 3.25 0 0 0 0 6.5"/>
        </g>
    </svg>Agents</a></li>
            </ul>
        </li>
        <li>
            <span>MATERIEL</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=phone/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M17 19h2V5h-2zM7 14q.425 0 .713-.288T8 13t-.288-.712T7 12t-.712.288T6 13t.288.713T7 14m0 3q.425 0 .713-.288T8 16t-.288-.712T7 15t-.712.288T6 16t.288.713T7 17m0-6h6q.425 0 .713-.288T14 10V8q0-.425-.288-.712T13 7H7q-.425 0-.712.288T6 8v2q0 .425.288.713T7 11m3 3q.425 0 .713-.288T11 13t-.288-.712T10 12t-.712.288T9 13t.288.713T10 14m0 3q.425 0 .713-.288T11 16t-.288-.712T10 15t-.712.288T9 16t.288.713T10 17m3-3q.425 0 .713-.288T14 13t-.288-.712T13 12t-.712.288T12 13t.288.713T13 14m0 3q.425 0 .713-.288T14 16t-.288-.712T13 15t-.712.288T12 16t.288.713T13 17m4 4q-.575 0-1.012-.275T15.275 20H5q-.825 0-1.412-.587T3 18V6q0-.825.588-1.412T5 4h10.275q.275-.45.713-.725T17 3h2q.825 0 1.413.588T21 5v14q0 .825-.587 1.413T19 21z"/></svg>Téléphones fixes</a></li>
                <li><a href="<?= $base_url ?>index.php?page=mobile/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M10.5 20h3q.2 0 .35-.15t.15-.35t-.15-.35t-.35-.15h-3q-.2 0-.35.15t-.15.35t.15.35t.35.15M7 23q-.825 0-1.412-.587T5 21V3q0-.825.588-1.412T7 1h10q.825 0 1.413.588T19 3v18q0 .825-.587 1.413T17 23zm0-7h10V6H7z"/></svg>Téléphones mobiles</a></li>
                <?php
                    // Tableau des équipements
                    $equipments_types = [
                        'box' => '<svg style="vertical-align: middle; margin-right: 3.5px; margin-top: 3px;"xmlns="http://www.w3.org/2000/svg" width="24" height="32" viewBox="0 0 36 36"><path fill="#030303" d="M26.5 2h-17C8.7 2 8 2.7 8 3.5V34h20V3.5c0-.8-.7-1.5-1.5-1.5M18 30.5c-1.5 0-2.8-1.2-2.8-2.8S16.5 25 18 25s2.8 1.2 2.8 2.8s-1.3 2.7-2.8 2.7m5-7.9H13V21h10zm1-11H12V10h12zm0-4H12V6h12z" class="clr-i-solid clr-i-solid-path-1"/><circle cx="18" cy="27.8" r="1.2" fill="#030303" class="clr-i-solid clr-i-solid-path-2"/><path fill="none" d="M0 0h36v36H0z"/></svg>&nbsp; Box',
                        'routeur' => '<svg style="vertical-align: middle; margin-right: 3.5px;"xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M20 3H4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2m-5 5h-2V6h2zm4 0h-2V6h2zm1 5H4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2m-5 5h-2v-2h2zm4 0h-2v-2h2z"/></svg>&nbsp; Routeur',
                        'transmetteur' => '<svg style="vertical-align: middle; margin-right: 3.5px; margin-left: 2px;margin-top: 1px;"xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 14 14"><path fill="#030303" fill-rule="evenodd" d="M1.5.407a1.5 1.5 0 0 0-1.5 1.5v2.925a1.5 1.5 0 0 0 1.5 1.5h11a1.5 1.5 0 0 0 1.5-1.5V1.907a1.5 1.5 0 0 0-1.5-1.5zM0 9.168a1.5 1.5 0 0 1 1.5-1.5h11a1.5 1.5 0 0 1 1.5 1.5v2.925a1.5 1.5 0 0 1-1.5 1.5h-11a1.5 1.5 0 0 1-1.5-1.5zM2.046 3.37a1.125 1.125 0 1 1 2.25 0a1.125 1.125 0 0 1-2.25 0m0 7.262a1.125 1.125 0 1 1 2.25 0a1.125 1.125 0 0 1-2.25 0M6.875 3.37c0-.345.28-.625.625-.625H11a.625.625 0 1 1 0 1.25H7.5a.625.625 0 0 1-.625-.625m.625 6.637a.625.625 0 1 0 0 1.25H11a.625.625 0 1 0 0-1.25z" clip-rule="evenodd"/></svg>&nbsp; Transmetteur'
                    ];

                    // Génération dynamique des liens
                    foreach ($equipments_types as $type_key => $type_label) {
                        // Ajoute la classe active si c'est le type courant
                        $active_class = ($current_type === $type_key) ? 'active' : '';
                        echo '<li><a href="'.$base_url.'index.php?page=equipment/index&type='.$type_key.'" class="nav_link '.$active_class.'">'.$type_label.'</a></li>';
                    }
                ?>
                <li><a href="<?= $base_url ?>index.php?page=equipment/equipment_pabx_index" class="nav_link"><svg style="margin-bottom:2px; margin-right: 12px;"; class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" fill-rule="evenodd" d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm4.996 2a1 1 0 0 0 0 2h.01a1 1 0 1 0 0-2zM11 8a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2zm-4.004 3a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2zM11 11a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2zm-4.004 3a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2zM11 14a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2z" clip-rule="evenodd"/></svg>Pabx</a></li>
            </ul>
        </li>
        <li>
            <span>LIGNES</span>
            <ul>
                <li><a href="<?= $base_url ?>index.php?page=phone_line/index" class="nav_link"><svg class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" d="M16 11V8h-3V6h3V3h2v3h3v2h-3v3zm3.95 10q-3.125 0-6.175-1.362t-5.55-3.863t-3.862-5.55T3 4.05q0-.45.3-.75t.75-.3H8.1q.35 0 .625.238t.325.562l.65 3.5q.05.4-.025.675T9.4 8.45L6.975 10.9q.5.925 1.187 1.787t1.513 1.663q.775.775 1.625 1.438T13.1 17l2.35-2.35q.225-.225.588-.337t.712-.063l3.45.7q.35.1.575.363T21 15.9v4.05q0 .45-.3.75t-.75.3"/></svg>Lignes téléphoniques</a></li>
                <li><a href="<?= $base_url ?>index.php?page=emergency/index" class="nav_link"><svg style="margin-right: 6px"; class="icon" width="24" height="24" viewBox="0 0 24 24"><path fill="#030303" fill-rule="evenodd" d="M19 2v3h3v4h-3v3h-4V9h-3V5h3V2zm-7.59 13.22l-1.442 2.416a14.3 14.3 0 0 1-3.637-3.637l2.416-1.442l-1.879-6.575l-5.848.7l.051.937a16.2 16.2 0 0 0 2.078 7.089a16.2 16.2 0 0 0 2.643 3.467a16.2 16.2 0 0 0 3.467 2.642a16.2 16.2 0 0 0 7.089 2.078l.936.052l.701-5.848l-6.575-1.88Z" clip-rule="evenodd"/></svg>    
                Urgences</a></li>
            </ul>
        </li>
        <li><a href="<?= $base_url ?>logout.php"class="nav_link">SE DECONNECTER</a></li>
    </ul>
</nav>


<?php

//Démarrer une cession PHP
session_start();

// Si l'utilisateur est connecté
// Affiche le message de bienvenue avec le nom de l'utilisateur
// Affiche le lien 'Se déconnecter' et dirige vers le fichier 'logout.php
if(isset($_SESSION['email'])) {
    echo "<h2>Bienvenue,". $_SESSION['email'] . "!</h2>";
    echo "<p><a href='logout.php'>Se déconnecter</a></p>";

// Si l'utilisateur n'est pas connecté
// On affiche le message 'Veuillez vous connecter !'
// Redirige l’utilisateur vers la page login.php
} else {
    $_SESSION['message'] = 'Veuillez vous connecter !';
    header("Location: login.php");
    exit();
}
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

//Démarrer une cession PHP
session_start();
require_once 'config/db.php';

$email = $_POST['email'];
$password = $_POST['password'];


if(empty($email) && empty($password)) {

    echo "Veuillez saisir les champs requis"
    // $_SESSION['email'] = $email;
    // header('Location: index.php');
    // exit();

} else {
    echo "Nom d'utilisateur ou Mot de passe incorrect(s)";
    header('Location: login.php');
    exit();

}
<?php
session_start();
include 'conf.php';

if (!isset($_SESSION['Sid'])) {
    echo "Erreur : utilisateur non connecté.";
    exit;
}

$erreur = "";
$description = "";
$date = date('Y-m-d'); // Par défaut : aujourd'hui
$num_utilisateur = $_SESSION['Sid'];





?>
<?php

$host     = "localhost";
$username = "root";
$password = "fabio";
$dbname    = "tp_fichiers";

// Création de la connexion
$conn = mysqli_connect($host, $username, $password, $dbname);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

?>

<?php
include("config/connexion.php");

// VÉRIFICATION DE L'ID contenu dans l'URL
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET["id"]);

// Récupérer les infos du fichier avant de le supprimer

$sql = "SELECT * FROM fichiers WHERE id = '$id'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultat) == 0) {
    // Fichier introuvable en BDD
    header("Location: index.php?msg=introuvable");
    exit();
}

$fichier = mysqli_fetch_assoc($resultat);

// Supprimer le fichier physique du dossier uploads/ 
if (file_exists($fichier["chemin"])) {
    // La fonction unlink() supprime un fichier sur le serveur
    unlink($fichier["chemin"]);
}

// Supprimer le fichier  dans la base de données ---
$sql_suppr = "DELETE FROM fichiers WHERE id = '$id'";
$stmt2 = mysqli_prepare($conn, $sql_suppr);
mysqli_stmt_execute($stmt2);

// Vérifier que la suppression a bien eu lieu
if (mysqli_stmt_affected_rows($stmt2) > 0) {
    // Succès : redirection avec un message de confirmation
    $nom = urlencode($fichier["nom_original"]);
    header("Location: index.php?succes=1&nom=" . $nom);
} else {
    header("Location: index.php?erreur=1");
}

mysqli_close($conn);
exit();
?>

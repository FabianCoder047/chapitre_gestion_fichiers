<?php

include("config/connexion.php");

// --- RÉCUPÉRER L'ID DANS L'URL ---
// Quand on clique sur "Voir", si l'URL est : detail.php?id=5
// $_GET["id"] récupère la valeur "5"

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    // Si on n'a pas d'ID valide dans l'URL, on redirige vers accueil
    header("Location: index.php");
    exit();
}

$id = intval($_GET["id"]); // intval() s'assure que c'est bien un nombre entier

// RÉCUPÉRER LE FICHIER EN BASE DE DONNÉES 
$sql = "SELECT * FROM fichiers WHERE id = '$id'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);

// Vérifier que le fichier existe
if (mysqli_num_rows($resultat) == 0) {
    //On redirige vers accueil si aucun résultat trouvé
    header("Location: index.php");
    exit();
}

// Récupérer les données sous forme de tableau associatif avec fetch_assoc
$fichier = mysqli_fetch_assoc($resultat);

// Préparer quelques infos utiles pour l'affichage
$est_image    = str_starts_with($fichier["type_mime"], "image/");//On détermine le type de fichier
$taille_ko    = round($fichier["taille"] / 1024, 1);//On convertit la taille en kilo-octets
$date_formatee = date("d/m/Y à H:i", strtotime($fichier["date_upload"]));//On formate la date pour un meilleur affichage
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail — <?= htmlspecialchars($fichier["nom_original"]) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="conteneur">

    <header>
        <!-- On affiche l'icone du type du fichier donc soit image ou document -->
        <span class="icone"><?= $est_image ? "🖼️" : "📄" ?></span>
        <div>
            <h1>Détail du fichier</h1>
            <p><?= htmlspecialchars($fichier["nom_original"]) ?></p>
        </div>
    </header>

    <!-- NAVIGATION -->
    <?php include "includes/navbar.php" ?>

    <!-- APERÇU DU FICHIER -->
    <div class="carte">
        <h2> Aperçu</h2>

        <div class="detail-image">
            <?php if ($est_image): ?>
                <!-- Affichage de l'image en grand -->
                <img src="<?= htmlspecialchars($fichier["chemin"]) ?>"
                     alt="<?= htmlspecialchars($fichier["nom_original"]) ?>">

            <?php else: ?>
                <!-- Pour un PDF, on propose un lien d'ouverture -->
                <p style="font-size:5rem;">📄</p>
                <p style="color:#666; margin:15px 0;">Ce fichier est un PDF.</p>
                <a href="<?= htmlspecialchars($fichier["chemin"]) ?>"
                   target="_blank"
                   class="btn btn-bleu">🔗 Ouvrir le PDF dans un nouvel onglet</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- INFORMATIONS DU FICHIER -->
    <div class="carte">
        <h2>Informations</h2>

        <div class="infos-fichier">
            <span class="label">Nom original :</span>
            <span class="valeur"><?= htmlspecialchars($fichier["nom_original"]) ?></span>

            <span class="label">Nom sur serveur :</span>
            <span class="valeur"><?= htmlspecialchars($fichier["nom_serveur"]) ?></span>

            <span class="label">Chemin complet :</span>
            <span class="valeur"><?= htmlspecialchars($fichier["chemin"]) ?></span>

            <span class="label">Type MIME :</span>
            <span class="valeur">
                <span class="badge-type"><?= $fichier["type_mime"] ?></span>
            </span>

            <span class="label">Taille :</span>
            <span class="valeur"><?= $taille_ko ?> Ko (<?= number_format($fichier["taille"]) ?> octets)</span>

            <span class="label">Uploadé le :</span>
            <span class="valeur"><?= $date_formatee ?></span>
        </div>
    </div>

    <!-- ACTIONS -->
    <div class="carte">
        <h2> Actions</h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="index.php" class="btn btn-bleu"> Retour à l'accueil</a>
            <a href="supprimer.php?id=<?= $fichier["id"] ?>"
               class="btn btn-rouge"
               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce fichier ?')">
                Supprimer ce fichier
            </a>
        </div>
    </div>
</div>

</body>
</html>
<?php
mysqli_close($conn);
?>

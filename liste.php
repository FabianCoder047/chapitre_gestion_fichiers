<?php
include("config/connexion.php");

// FILTRE PAR TYPE L'URL peut contenir ?filtre=image ou ?filtre=pdf
$filtre = isset($_GET["filtre"]) ? $_GET["filtre"] : "tous";

// Construction de la requête selon le filtre choisi
if ($filtre == "image") {
    $sql = "SELECT * FROM fichiers WHERE type_mime LIKE 'image/%' ORDER BY date_upload DESC";
} elseif ($filtre == "pdf") {
    $sql = "SELECT * FROM fichiers WHERE type_mime = 'application/pdf' ORDER BY date_upload DESC";
} else {
    $sql = "SELECT * FROM fichiers ORDER BY date_upload DESC";
}

$resultat    = mysqli_query($conn, $sql);
$nb_fichiers = mysqli_num_rows($resultat);

// GESTION DES MESSAGES DE RETOUR
$message      = "";
$type_message = "";

if (isset($_GET["succes"])) {
    $nom_supprime = isset($_GET["nom"]) ? htmlspecialchars(urldecode($_GET["nom"])) : "Le fichier";
    $message = "✅ \"" . $nom_supprime . "\" a été supprimé avec succès.";
    $type_message = "succes";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des fichiers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="conteneur">

    <header>
        <span class="icone">📋</span>
        <div>
            <h1>Tous les fichiers</h1>
            <p>Consultez, filtrez et gérez vos fichiers uploadés</p>
        </div>
    </header>

    <!-- NAVIGATION -->
    <?php include "includes/navbar.php" ?>

    <!-- MESSAGE -->
    <?php if ($message != ""): ?>
        <div class="message <?= $type_message ?>"><?= $message ?></div>
    <?php endif; ?>

    <!-- FILTRES PAR TYPE -->
    <div class="carte">
        <h2>🔍 Filtrer par type</h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="liste.php?filtre=tous"
               class="btn <?= $filtre=='tous' ? 'btn-bleu' : '' ?>"
               style="<?= $filtre!='tous' ? 'background:#eee; color:#333; border:2px solid #ddd' : '' ?>">
                📁 Tous
            </a>
            <a href="liste.php?filtre=image"
               class="btn <?= $filtre=='image' ? 'btn-bleu' : '' ?>"
               style="<?= $filtre!='image' ? 'background:#eee; color:#333; border:2px solid #ddd' : '' ?>">
                🖼️ Images seulement
            </a>
            <a href="liste.php?filtre=pdf"
               class="btn <?= $filtre=='pdf' ? 'btn-bleu' : '' ?>"
               style="<?= $filtre!='pdf' ? 'background:#eee; color:#333; border:2px solid #ddd' : '' ?>">
                📄 PDF seulement
            </a>
        </div>
    </div>

    <!-- TABLEAU DES FICHIERS -->
    <div class="carte">
        <h2>
            📂 Résultats
            <span style="font-weight:normal; font-size:0.9rem; color:#888;">
                — <?= $nb_fichiers ?> fichier(s) trouvé(s)
            </span>
        </h2>

        <?php if ($nb_fichiers == 0): ?>
            <p style="color:#999; text-align:center; padding:30px;">
                Aucun fichier pour ce filtre.
                <?php if ($filtre != "tous"): ?>
                    <br><a href="liste.php" style="color:#3498db;">Voir tous les fichiers</a>
                <?php else: ?>
                    <br><a href="index.php" style="color:#3498db;">Uploader un fichier</a>
                <?php endif; ?>
            </p>

        <?php else: ?>
            <div class="tableau-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Aperçu</th>
                            <th>Nom du fichier</th>
                            <th>Type MIME</th>
                            <th>Taille</th>
                            <th>Date upload</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $compteur = 1;
                    while ($fichier = mysqli_fetch_assoc($resultat)):
                        $taille_ko = round($fichier["taille"] / 1024, 1);
                        $est_image = str_starts_with($fichier["type_mime"], "image/");
                    ?>
                        <tr>
                            <td style="color:#aaa; font-size:0.85rem;"><?= $compteur ?></td>
                            <td>
                                <?php if ($est_image): ?>
                                    <img src="<?= htmlspecialchars($fichier["chemin"]) ?>"
                                         alt="aperçu" class="miniature">
                                <?php else: ?>
                                    <span class="icone-fichier">📄</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($fichier["nom_original"]) ?></strong>
                                <br>
                                <span style="font-size:0.78rem; color:#aaa;">
                                    <?= htmlspecialchars($fichier["nom_serveur"]) ?>
                                </span>
                            </td>
                            <td><span class="badge-type"><?= $fichier["type_mime"] ?></span></td>
                            <td><?= $taille_ko ?> Ko</td>
                            <td style="font-size:0.85rem;">
                                <?= date("d/m/Y", strtotime($fichier["date_upload"])) ?>
                                <br>
                                <span style="color:#aaa;">
                                    <?= date("H:i", strtotime($fichier["date_upload"])) ?>
                                </span>
                            </td>
                            <td>
                                <a href="detail.php?id=<?= $fichier["id"] ?>" class="btn btn-vert">Voir</a>
                                &nbsp;
                                <a href="supprimer.php?id=<?= $fichier["id"] ?>"
                                   class="btn btn-rouge"
                                   onclick="return confirm('Supprimer ce fichier définitivement ?')">
                                   Sup.
                                </a>
                            </td>
                        </tr>
                    <?php
                        $compteur++;
                    endwhile;
                    ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
<?php
mysqli_close($conn);
?>

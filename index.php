<?php
include("config/connexion.php");

// Variable pour stocker les messages à afficher
$message = "";
$type_message = "";

// ============================================
// TRAITEMENT DE L'UPLOAD
// Ce bloc s'exécute seulement si le formulaire est soumis
// ============================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Vérifier qu'un fichier a bien été sélectionné
    if ($_FILES["fichier"]["error"] == UPLOAD_ERR_NO_FILE) {
        $message = "⚠️ Veuillez sélectionner un fichier.";
        $type_message = "erreur";
    } else {

        // RÉCUPÉRATION DES INFOS DU FICHIER 
        $nom_original = $_FILES["fichier"]["name"];         
        $taille       = $_FILES["fichier"]["size"];         
        $type_mime    = $_FILES["fichier"]["type"];         
        $fichier_tmp  = $_FILES["fichier"]["tmp_name"];     

        //  VÉRIFICATION DU TYPE 
        // On définit les types autorisés
        $types_autorises = ["image/jpeg", "image/png", "image/gif", "application/pdf"];

        if (!in_array($type_mime, $types_autorises)) {
            $message = "Type de fichier non autorisé. Formats acceptés : JPG, PNG, GIF, PDF.";
            $type_message = "erreur";
        }

        // VÉRIFICATION DE LA TAILLE (Limite : 2 Mo = 2 * 1024 * 1024 = 2 097 152 octets)
        elseif ($taille > 2 * 1024 * 1024) {
            $message = "Fichier trop lourd. Taille maximale : 2 Mo.";
            $type_message = "erreur";
        }

        // TOUT EST OK : ON SAUVEGARDE LE FICHIER
        else {
            // Créer un nom unique pour éviter les conflits avec la fonction uniqid()
            // uniqid() génère un identifiant unique basé sur l'heure
            $extension   = pathinfo($nom_original, PATHINFO_EXTENSION); 
            $nom_serveur = uniqid("fichier_") . "." . $extension;       
            $chemin      = "uploads/" . $nom_serveur;                   
            // Déplacer le fichier du dossier temporaire vers notre dossier uploads/
            if (move_uploaded_file($fichier_tmp, $chemin)) {

                // ENREGISTREMENT EN BASE DE DONNÉES 
                $sql = "INSERT INTO fichiers (nom_original, nom_serveur, chemin, type_mime, taille)
                        VALUES ('$nom_original', '$nom_serveur', '$chemin', '$type_mime', '$taille')";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_execute($stmt);

                $message = "✅ Fichier \"" . htmlspecialchars($nom_original) . "\" uploadé avec succès !";
                $type_message = "succes";

            } else {
                $message = "❌ Erreur lors de la sauvegarde du fichier sur le serveur.";
                $type_message = "erreur";
            }
        }
    }
}

// RÉCUPÉRATION DE TOUS LES FICHIERS
$sql_liste = "SELECT * FROM fichiers ORDER BY date_upload DESC";
$resultat  = mysqli_query($conn, $sql_liste);

// Compter le nombre de fichiers
$nb_fichiers = mysqli_num_rows($resultat);

// Calculer la taille totale
$sql_taille = "SELECT SUM(taille) AS total FROM fichiers";
$res_taille = mysqli_query($conn, $sql_taille);
$ligne_taille = mysqli_fetch_assoc($res_taille);
$taille_totale = $ligne_taille["total"] ? round($ligne_taille["total"] / 1024) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP Gestion de Fichiers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="conteneur">

    <!-- EN-TÊTE -->
    <header>
        <span class="icone">📁</span>
        <div>
            <h1>Gestionnaire de Fichiers</h1>
            <p>TP PHP — Upload, stockage et gestion de fichiers</p>
        </div>
    </header>

    <!-- NAVIGATION -->
    <?php include "includes/navbar.php" ?>

    <!-- STATISTIQUES RAPIDES -->
    <div class="stats">
        <div class="stat-carte">
            <div class="chiffre"><?= $nb_fichiers ?></div>
            <div class="libelle">Fichier(s) stocké(s)</div>
        </div>
        <div class="stat-carte">
            <div class="chiffre"><?= $taille_totale ?> Ko</div>
            <div class="libelle">Espace utilisé</div>
        </div>
        
    </div>

    <!-- AFFICHAGE DU MESSAGE (succès ou erreur) -->
    <?php if ($message != ""): ?>
        <div class="message <?= $type_message ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE D'UPLOAD -->
    <div class="carte">
        <h2>Uploader un fichier</h2>

        <form action="index.php" method="POST" enctype="multipart/form-data">
        <!-- IMPORTANT : enctype="multipart/form-data" est OBLIGATOIRE pour les fichiers ! -->

            <div class="zone-upload">
                <span class="upload-icone">☁️</span>
                <p>Glissez votre fichier ici ou</p>
                <!-- L'input de type file permet de sélectionner un fichier -->
                <input type="file" name="fichier" accept=".jpg,.jpeg,.png,.gif,.pdf">
                <p style="margin-top:10px; font-size:0.82rem; color:#999;">
                    Formats acceptés : <strong>JPG, PNG, GIF, PDF</strong> — Max : <strong>2 Mo</strong>
                </p>
            </div>

            <button type="submit" class="btn btn-bleu"> Envoyer le fichier</button>
        </form>
    </div>

    <!-- LISTE DES DERNIERS FICHIERS -->
    <div class="carte">
        <h2>Fichiers uploadés (<?= $nb_fichiers ?>)</h2>

        <?php if ($nb_fichiers == 0): ?>
            <p style="color:#999; text-align:center; padding:20px;">
                Aucun fichier pour l'instant. Uploadez votre premier fichier ci-dessus !
            </p>

        <?php else: ?>
            <div class="tableau-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Aperçu</th>
                            <th>Nom du fichier</th>
                            <th>Type</th>
                            <th>Taille</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // On parcourt chaque fichier avec une boucle while
                    while ($fichier = mysqli_fetch_assoc($resultat)):
                        // Convertir la taille en Ko pour l'affichage
                        $taille_ko = round($fichier["taille"] / 1024, 1);
                        // Est-ce que c'est une image ?
                        $est_image = str_starts_with($fichier["type_mime"], "image/");
                    ?>
                        <tr>
                            <td>
                                <?php if ($est_image): ?>
                                    <!-- Si c'est une image, on affiche une miniature -->
                                    <img src="<?= htmlspecialchars($fichier["chemin"]) ?>"
                                         alt="aperçu" class="miniature">
                                <?php else: ?>
                                    <!-- Sinon, on affiche une icône PDF -->
                                    <span class="icone-fichier">📄</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($fichier["nom_original"]) ?></td>
                            <td><span class="badge-type"><?= $fichier["type_mime"] ?></span></td>
                            <td><?= $taille_ko ?> Ko</td>
                            <td><?= date("d/m/Y H:i", strtotime($fichier["date_upload"])) ?></td>
                            <td>
                                <!-- Lien vers la page de détail -->
                                <a href="detail.php?id=<?= $fichier["id"] ?>" class="btn btn-vert"> Voir</a>
                                &nbsp;
                                <!-- Lien vers la suppression -->
                                <a href="supprimer.php?id=<?= $fichier["id"] ?>"
                                   class="btn btn-rouge"
                                   onclick="return confirm('Supprimer ce fichier ?')"> Supprimer</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php
// Fermer la connexion à la base de données
mysqli_close($conn);
?>

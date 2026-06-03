# 📁 TP PHP — Upload et Gestion de Fichiers

## 🎯 Objectif du TP
Apprendre à gérer des fichiers côté serveur en PHP :
- Uploader une image ou un document
- Vérifier le type et la taille
- Enregistrer le chemin dans une base de données (mysqli)
- Afficher et supprimer les fichiers

---

## 📂 Structure du projet

```
tp_fichiers/
│
├── connexion.php       ← Connexion à la base de données
├── index.php           ← Page principale : formulaire d'upload + liste
├── detail.php          ← Affiche les détails d'un fichier
├── liste.php           ← Liste tous les fichiers avec filtre par type
├── supprimer.php       ← Supprime un fichier (serveur + BDD)
├── style.css           ← Mise en forme de toutes les pages
├── creation_base.sql   ← Script SQL à exécuter dans phpMyAdmin
│
└── uploads/            ← Dossier où sont stockés les fichiers uploadés
        (doit exister et être accessible en écriture)
```

---

## ⚙️ Installation (étape par étape)

### Étape 1 — Placer le projet
Copier le dossier `tp_fichiers/` dans :
- **XAMPP** : `C:/xampp/htdocs/tp_fichiers/`
- **WAMP**  : `C:/wamp/www/tp_fichiers/`

### Étape 2 — Créer la base de données
1. Ouvrir **phpMyAdmin** : [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Cliquer sur **"Nouveau"** (colonne de gauche)
3. Nommer la base : `tp_fichiers` → Cliquer **Créer**
4. Aller dans l'onglet **SQL**
5. Copier-coller le contenu du fichier `creation_base.sql`
6. Cliquer **Exécuter**

### Étape 3 — Configurer la connexion
Ouvrir `connexion.php` et vérifier/modifier :
```php
$hote        = "localhost";   // Laisser tel quel (XAMPP/WAMP)
$utilisateur = "root";        // Utilisateur MySQL par défaut
$mot_de_passe = "";           // Vide sur XAMPP, "root" sur certains WAMP
$base        = "tp_fichiers"; // Nom de la base créée à l'étape 2
```

### Étape 4 — Vérifier le dossier uploads/
Le dossier `uploads/` doit :
- Exister dans le projet ✅ (il est déjà créé)
- Avoir les droits d'écriture (normalement OK sous XAMPP/WAMP)

### Étape 5 — Lancer le projet
Ouvrir dans le navigateur :
👉 [http://localhost/tp_fichiers/index.php](http://localhost/tp_fichiers/index.php)

---

## 📚 Concepts PHP couverts dans ce TP

| Concept | Fichier | Explication |
|---|---|---|
| `$_FILES` | index.php | Tableau contenant les infos du fichier uploadé |
| `$_FILES["fichier"]["error"]` | index.php | Code d'erreur d'upload |
| `$_FILES["fichier"]["type"]` | index.php | Type MIME du fichier |
| `$_FILES["fichier"]["size"]` | index.php | Taille en octets |
| `move_uploaded_file()` | index.php | Déplace le fichier temporaire |
| `uniqid()` | index.php | Génère un nom unique |
| `mysqli_connect()` | connexion.php | Connexion à MySQL |
| `mysqli_prepare()` | index.php | Requête préparée (sécurité) |
| `mysqli_stmt_bind_param()` | index.php | Lier les paramètres |
| `mysqli_query()` | index.php | Exécuter une requête SELECT |
| `mysqli_fetch_assoc()` | index.php | Récupérer une ligne |
| `unlink()` | supprimer.php | Supprimer un fichier |
| `file_exists()` | supprimer.php | Vérifier si un fichier existe |
| `$_GET` | detail.php | Récupérer un paramètre d'URL |
| `htmlspecialchars()` | index.php | Sécuriser l'affichage HTML |

---

## 🏋️ Exercices pour aller plus loin

1. **Facile** : Ajouter un champ "description" dans le formulaire et la BDD
2. **Facile** : Afficher le nombre d'images et de PDFs séparément dans les stats
3. **Moyen** : Permettre de modifier le nom d'un fichier (page `modifier.php`)
4. **Moyen** : Ajouter la pagination (afficher 5 fichiers par page)
5. **Difficile** : Permettre l'upload de plusieurs fichiers en même temps

---

## ❓ FAQ — Erreurs courantes

**"Erreur de connexion"**
→ Vérifier les identifiants dans `connexion.php`

**"Table 'fichiers' doesn't exist"**
→ Exécuter le fichier `creation_base.sql` dans phpMyAdmin

**Fichier uploadé mais pas affiché**
→ Vérifier que le dossier `uploads/` existe bien

**"move_uploaded_file() failed"**
→ Le dossier `uploads/` n'a pas les droits d'écriture

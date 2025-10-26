<?php
session_start();
date_default_timezone_set('Africa/Porto-Novo');

// Vérifier que c'est bien une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$errors = [];
$old = [];

// Récupérer et nettoyer les données
$nom = trim($_POST['nom_tache'] ?? '');
$desc = trim($_POST['description'] ?? '');
$date = trim($_POST['date_creation'] ?? '');
$code = trim($_POST['code_secret'] ?? '');

// Sauvegarder les anciennes valeurs
$old['nom_tache'] = $nom;
$old['description'] = $desc;

// ============================================
// VALIDATION DU NOM DE LA TÂCHE
// ============================================
if (strlen($nom) < 5) {
    $errors['nom_tache'] = 'Le nom de la tâche doit contenir au moins 5 caractères.';
} elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s]+$/u", $nom)) {
    $errors['nom_tache'] = 'Le nom ne doit contenir que des lettres et espaces (pas de chiffres ni caractères spéciaux).';
}

// ============================================
// VALIDATION DE LA DESCRIPTION
// ============================================
if (strlen($desc) < 100) {
    $errors['description'] = 'La description doit contenir au moins 100 caractères.';
}

// ============================================
// VALIDATION DU FICHIER UPLOADÉ
// ============================================
if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors['fichier'] = 'Veuillez sélectionner un fichier (PDF ou image).';
} elseif ($_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
    $errors['fichier'] = 'Erreur lors de l\'upload du fichier.';
} else {
    $file = $_FILES['fichier'];
    $fileTmpPath = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileOriginalName = $file['name'];

    // Vérifier le type MIME réel du fichier
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileTmpPath);
    finfo_close($finfo);

    // Types autorisés
    $allowedPdf = ['application/pdf'];
    $allowedImages = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];

    $isPdf = in_array($mimeType, $allowedPdf);
    $isImage = in_array($mimeType, $allowedImages);

    if (!$isPdf && !$isImage) {
        $errors['fichier'] = 'Le fichier doit être un PDF ou une image (JPEG, PNG, GIF, WEBP).';
    } else {
        // Validation de la taille selon le type
        if ($isPdf) {
            // PDF : max 5 Mo (5 * 1024 * 1024 bytes)
            if ($fileSize > 5 * 1024 * 1024) {
                $errors['fichier'] = 'Le fichier PDF ne doit pas dépasser 5 Mo.';
            }
        } elseif ($isImage) {
            // Image : entre 1 Ko et 3 Mo
            if ($fileSize < 1024) {
                $errors['fichier'] = 'L\'image doit faire au moins 1 Ko.';
            } elseif ($fileSize > 3 * 1024 * 1024) {
                $errors['fichier'] = 'L\'image ne doit pas dépasser 3 Mo.';
            }
        }
    }
}

// ============================================
// SI DES ERREURS EXISTENT, RETOURNER AU FORMULAIRE
// ============================================
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: form.php');
    exit;
}

// ============================================
// TOUT EST VALIDE : ENREGISTRER LE FICHIER
// ============================================

// Générer un nom unique pour le fichier
$timestamp = time();
$extension = pathinfo($fileOriginalName, PATHINFO_EXTENSION);
$uniqueFileName = $timestamp . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($fileOriginalName, PATHINFO_FILENAME)) . '.' . $extension;
$uploadDir = 'file/';
$destinationPath = $uploadDir . $uniqueFileName;

// Créer le dossier file/ s'il n'existe pas
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Déplacer le fichier uploadé
if (!move_uploaded_file($fileTmpPath, $destinationPath)) {
    $_SESSION['errors'] = ['fichier' => 'Erreur lors de la sauvegarde du fichier.'];
    $_SESSION['old'] = $old;
    header('Location: form.php');
    exit;
}

// ============================================
// ENREGISTRER DANS inscription.txt
// ============================================

$dataFile = 'data/inscription.txt';

// Créer le dossier data/ s'il n'existe pas
if (!is_dir('data')) {
    mkdir('data', 0755, true);
}

// Calculer le numéro auto-incrémenté
$numero = 1;
if (file_exists($dataFile)) {
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $numero = count($lines) + 1;
}

// Format : numéro%nom%description%date%code%fichier
// ✅ CORRECT
$line = $numero . '%' . $nom . '%' . $desc . '%' . $date . '%' . $code . '%' . $destinationPath . "\n";

// Ouvrir le fichier en mode ajout avec verrouillage
$fp = fopen($dataFile, 'a');
if ($fp) {
    if (flock($fp, LOCK_EX)) {
        fwrite($fp, $line);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
} else {
    $_SESSION['errors'] = ['general' => 'Impossible d\'enregistrer la tâche.'];
    $_SESSION['old'] = $old;
    header('Location: form.php');
    exit;
}

// ============================================
// SUCCÈS : REDIRIGER AVEC MESSAGE
// ============================================
$_SESSION['success'] = 'Tâche ajoutée avec succès ! Redirection automatique vers la liste...';
header('Location: form.php');
exit;

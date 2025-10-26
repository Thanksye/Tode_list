<?php
session_start();

// Définir le fuseau horaire
date_default_timezone_set('Africa/Porto-Novo');

// Générer la date et le code SECRET UNE SEULE FOIS par session
// Si l'utilisateur revient avec des erreurs, on garde les mêmes valeurs
if (!isset($_SESSION['temp_date']) || !isset($_SESSION['temp_code'])) {
    // Générer la date au format demandé : "15 Octobre 2025 14h 30 min 45s"
    $moisFrancais = [
        'Janvier',
        'Février',
        'Mars',
        'Avril',
        'Mai',
        'Juin',
        'Juillet',
        'Août',
        'Septembre',
        'Octobre',
        'Novembre',
        'Décembre'
    ];
    $_SESSION['temp_date'] = date('j') . ' ' . $moisFrancais[date('n') - 1] . ' ' . date('Y H\h i') . ' min ' . date('s') . 's';

    // Fonction pour générer un code secret aléatoire avec ordre mélangé
    $lettres = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 3);
    $chiffres = substr(str_shuffle('0123456789'), 0, 4);
    $special = substr(str_shuffle('@#$%&?!'), 0, 1);
    $code = str_split($lettres . $chiffres . $special);
    shuffle($code);
    $_SESSION['temp_code'] = implode('', $code);
}

$date_creation = $_SESSION['temp_date'];
$code_secret = $_SESSION['temp_code'];

// Récupérer les erreurs et anciennes valeurs depuis la session
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';

// Si succès, nettoyer TOUTE la session
if ($success) {
    unset($_SESSION['temp_date'], $_SESSION['temp_code']);
}

// Nettoyer les erreurs et anciennes valeurs
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Todo List - Formulaire</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f7f7f7;
        }

        form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .error {
            color: red;
            font-size: 0.9em;
            margin-top: 3px;
            display: block;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 15px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .btn-list {
            background-color: #6c757d;
            margin-left: 10px;
        }

        .btn-list:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>

    <h2>📝 Ajouter une tâche</h2>

    <?php if ($success): ?>
        <div class="success">
            <?= htmlspecialchars($success) ?>
            <br><a href="list.php">Voir la liste des tâches</a>
        </div>
        <script>
            // Redirection automatique après 3 secondes
            setTimeout(function() {
                window.location.href = 'list.php';
            }, 3000);
        </script>
    <?php endif; ?>

    <form action="process.php" method="POST" enctype="multipart/form-data" novalidate>

        <label for="nom_tache">Nom de la tâche :</label>
        <input type="text" id="nom_tache" name="nom_tache" value="<?= htmlspecialchars($old['nom_tache'] ?? '') ?>">
        <?php if (isset($errors['nom_tache'])): ?>
            <span class="error"><?= htmlspecialchars($errors['nom_tache']) ?></span>
        <?php endif; ?>

        <label for="description">Description (min 100 caractères) :</label>
        <textarea id="description" name="description" rows="5"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        <?php if (isset($errors['description'])): ?>
            <span class="error"><?= htmlspecialchars($errors['description']) ?></span>
        <?php endif; ?>

        <label for="date_creation">Date de création :</label>
        <input type="text" id="date_creation" name="date_creation" value="<?= htmlspecialchars($date_creation) ?>" readonly>

        <label for="code_secret">Code secret :</label>
        <input type="text" id="code_secret" name="code_secret" value="<?= htmlspecialchars($code_secret) ?>" readonly>

        <label for="fichier">Fichier lié (PDF ou image) :</label>
        <input type="file" id="fichier" name="fichier" accept="application/pdf,image/*">
        <?php if (isset($errors['fichier'])): ?>
            <span class="error"><?= htmlspecialchars($errors['fichier']) ?></span>
        <?php endif; ?>

        <div>
            <button type="submit">Enregistrer</button>
            <button type="button" class="btn-list" onclick="window.location.href='list.php'">Voir la liste</button>
        </div>

    </form>

</body>

</html>
<?php
// Fichier contenant les tâches
$dataFile = 'data/inscription.txt';

// Tableau pour stocker toutes les tâches
$taches = [];

// Vérifier si le fichier existe et le lire
if (file_exists($dataFile)) {
    // Lire toutes les lignes du fichier
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Parser chaque ligne
    foreach ($lines as $line) {
        // Séparer les champs avec le délimiteur %
        $fields = explode('%', $line);

        // Vérifier qu'on a bien 6 champs
        if (count($fields) === 6) {
            $taches[] = [
                'numero' => $fields[0],
                'nom' => $fields[1],
                'description' => $fields[2],
                'date' => $fields[3],
                'code' => $fields[4],
                'fichier' => $fields[5]
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Todo List - Liste des tâches</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f7f7f7;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .btn-back {
            display: inline-block;
            background-color: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }

        .file-link {
            color: #007bff;
            text-decoration: none;
        }

        .file-link:hover {
            text-decoration: underline;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }

        .description {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>📋 Liste des tâches</h2>

        <a href="form.php" class="btn-back">← Retour au formulaire</a>

        <?php if (empty($taches)): ?>
            <div class="empty-message">
                Aucune tâche enregistrée pour le moment.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Nom de la tâche</th>
                        <th>Description</th>
                        <th>Date de création</th>
                        <th>Code secret</th>
                        <th>Fichier</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($taches as $tache): ?>
                        <tr>
                            <td><?= htmlspecialchars($tache['numero']) ?></td>
                            <td><?= htmlspecialchars($tache['nom']) ?></td>
                            <td>
                                <div class="description" title="<?= htmlspecialchars($tache['description']) ?>">
                                    <?= htmlspecialchars($tache['description']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($tache['date']) ?></td>
                            <td><?= htmlspecialchars($tache['code']) ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($tache['fichier']) ?>"
                                    class="file-link"
                                    target="_blank">
                                    📎 Voir le fichier
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 20px; color: #666;">
                <strong>Total :</strong> <?= count($taches) ?> tâche(s) enregistrée(s)
            </p>
        <?php endif; ?>

    </div>

</body>

</html>
<?php
// app/views/task_list.php
$content = '
<h2>Liste des Tâches</h2>
<a href="index.php?action=create" class="button">Ajouter une tâche</a>

<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Description</th>
            <th>Date de création</th>
            <th>Fichier</th>
        </tr>
    </thead>
    <tbody>';

foreach ($tasks as $task) {
    $content .= '
        <tr>
            <td>' . htmlspecialchars($task['title']) . '</td>
            <td>' . nl2br(htmlspecialchars($task['description'])) . '</td>
            <td>' . date('d/m/Y H:i', strtotime($task['created_at'])) . '</td>
            <td><a href="files/' . htmlspecialchars($task['fichier']) . '" target="_blank">' . htmlspecialchars($task['fichier']) . '</a></td>
        </tr>';
}

$content .= '
    </tbody>
</table>';
<h2>Liste des tâches</h2>
<ul>
<?php foreach ($tasks as $task): ?>
    <li>
        <strong><?= htmlspecialchars($task['title']) ?></strong><br>
        <?= nl2br(htmlspecialchars($task['description'])) ?><br>
        Créée le : <?= $task['created_at'] ?><br>
        <a href="files/<?= urlencode($task['fichier']) ?>" target="_blank">Fichier associé</a>
    </li>
<?php endforeach; ?>
</ul>

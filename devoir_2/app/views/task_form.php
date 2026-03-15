
<link rel="stylesheet" href="app/views/css/style.css">
<?php
// app/views/task_form.php
$content = '
<h2>Ajouter une nouvelle tâche</h2>
<form action="index.php?action=create" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="title">Titre:</label>
        <input type="text" id="title" name="title" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description"></textarea>
    </div>
    
    <div class="form-group">
        <label for="file">Fichier joint:</label>
        <input type="file" id="file" name="file" required>
    </div>
    
    <button type="submit">Enregistrer</button>
    <a href="index.php" class="button">anuler</a>
</form>
';
?>
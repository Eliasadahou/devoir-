<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="app/views/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gestion des Tâches</h1>
        <?php 
        include 'task_list.php';
        if (isset($content)) {
            echo $content;
        } 
        ?>
    </div>
</body>
</html>
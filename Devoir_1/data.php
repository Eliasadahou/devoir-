
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Données</title>
    <style>
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #fff;
            color: black;
        }
        +
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1, h3 {
            text-align: center;
            margin-top: 20px;
        }
        h1{
            color: green;

        }
    </style>
</head>
<body>

<h1>Les inscrits</h1>

<?php
// Vérifier si le fichier existe
if (file_exists('data.txt')) {
    // Lire toutes les lignes du fichier
    $lignes = file('data.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Vérifier s'il y a des données
    if (!empty($lignes)) {
        // Initialiser les compteurs
        $compteurM = 0;
        $compteurF = 0;

        echo "<table>";
        echo "<tr><th>Numéro</th><th>Nom</th><th>Prénom</th><th>Sexe</th><th>Spécialité</th><th>E-mail</th></tr>";
        
        $numero = 1;
        foreach ($lignes as $ligne) {
        
            $donnees = explode('  ', $ligne);
            
            // Vérifier que la ligne a au moins 6 éléments
            if (count($donnees) >= 6) {
                $nom = htmlspecialchars($donnees[0]);
                $prenom = htmlspecialchars($donnees[1]);
                $email = htmlspecialchars($donnees[2]);
                $specialite = htmlspecialchars($donnees[3]);
                $sexe = htmlspecialchars($donnees[4]);
                //$password = htmlspecialchars($donnees[5]); // pas affiché

                // Incrémenter les compteurs selon le sexe
                if ($sexe == 'M') {
                    $compteurM++;
                } elseif ($sexe == 'F') {
                    $compteurF++;
                }

                echo "<tr>";
                echo "<td>$numero</td>";
                echo "<td>$nom</td>";
                echo "<td>$prenom</td>";
                echo "<td>$sexe</td>";
                echo "<td>$specialite</td>";
                echo "<td>$email</td>";
                echo "</tr>";
                $numero++;
            }
        }
        echo "</table>";

        // Affichage des résultats
        echo "<h3>Nombre de soumissionnaires de CV de sexe Masculins (M) est  : $compteurM</h3>";
        echo "<h3>Nombre de soumissionnaires de CV de sexe Feminin (F) est : $compteurF</h3>";

    } else {
        echo "<p style='text-align:center;'>Aucune donnée à afficher.</p>";
    }
} else {
    echo "<p style='text-align:center;'>Le fichier data.txt n'existe pas.</p>";
}
?>
  <a href="devoir.php" style="display: block; text-align: center; margin-top: 20px;">Retour au formulaire</a>
</body>
</html>
<?php
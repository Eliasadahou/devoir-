<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoir</title>
    <link rel="stylesheet" href="">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0px 5px 10px 5px rgba(22, 22, 22);
            width: 25%;
            height:450px;
            margin: auto;
        }
        input[type="text"],
        input[type="password"],
        input[type="file"],
        select {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"],
        input[type="reset"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover,
        input[type="reset"]:hover {
            background-color: #218838;
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .error {
            color: red;
        }
        .success {
            color: green;
        }
    a{
        text-decoration: none;
        font-size: 1.3rem;
        color: #333;
    }
    a:hover{
        color: rgb(0, 140, 255);
    }
    </style>
</head>
<body>

<?php
// Fonction pour générer un mot de passe
function genererMotDePasse() {
    $chiffres = '0123456789';
    $lettres = 'abcdefghijklmnopqrstuvwxyz';
    $lettresMaj = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $caracteresSpeciaux = '@&#!';
    
    $motDePasse = '';

    // 4 chiffres
    for ($i = 0; $i < 4; $i++) {
        $motDePasse .= $chiffres[random_int(0, strlen($chiffres) - 1)];
    }

    // 3 lettres minuscules
    for ($i = 0; $i < 3; $i++) {
        $motDePasse .= $lettres[random_int(0, strlen($lettres) - 1)];
    }

    // 1 lettre majuscule
    $motDePasse .= $lettresMaj[random_int(0, strlen($lettresMaj) - 1)];

    // 1 caractère spécial
    $motDePasse .= $caracteresSpeciaux[random_int(0, strlen($caracteresSpeciaux) - 1)];

    // Mélanger les caractères
    $motDePasse = str_shuffle($motDePasse);

    return $motDePasse;
}

// Générer un mot de passe
$motDePasseGenere = genererMotDePasse();

// Initialiser un tableau pour stocker les messages
$messages = [];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des champs

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $specialite = trim($_POST['specialite']);
    $sexe = $_POST['Sexe'];
    $password = $_POST['password']; // On récupère celui du champ (généré automatiquement)
   
    // Vérification de la longueur de nom et prénom
    if (strlen($nom) < 3) {
        $messages[] = "Le nom doit contenir au moins 3 caractères.";
    }
    if (strlen($prenom) < 3) {
        $messages[] = "Le prénom doit contenir au moins 3 caractères.";
    }

    // Vérification du fichier envoyé
    if (isset($_FILES['CV']) && $_FILES['CV']['error'] === 0) {
        $fileTmpPath = $_FILES['CV']['tmp_name'];
        $fileName = $_FILES['CV']['name'];
        $fileSize = $_FILES['CV']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Vérifier l'extension et la taille
        if ($fileExtension !== 'pdf') {
            $messages[] = "Erreur : Le fichier doit être un PDF.";
        } elseif ($fileSize > (10 * 1024 * 1024)) { // 10 Mo
            $messages[] = "Erreur : Le fichier ne doit pas dépasser 10 Mo.";
        }
    } else {
        $messages[] = "Erreur lors du téléchargement du fichier.";
    }

    // Si pas d'erreurs, enregistrer dans data.txt
    if (empty($messages)) {
        $ligne = $nom . '  ' . $prenom . '  ' . $email . '  ' . $specialite . '  ' . $sexe . '  ' . $password . "\n";
        
        // Enregistrer à la fin du fichier
        file_put_contents('data.txt', $ligne, FILE_APPEND);

        echo "<p class='message success'>Formulaire envoyé et données enregistrées avec succès !</p>";
    } else {
        // Affichage des erreurs
        foreach ($messages as $msg) {
            echo "<p class='message error'>$msg</p>";
        }
        }
        }
?>

<?php
// Obtenir l'heure actuelle du serveur
$heureActuelle = date('H'); // "H" donne l'heure au format 00-23

// Vérifier l'intervalle
if ($heureActuelle >= 0 && $heureActuelle < 12) {
    echo "<p style='text-align:center;'>Bonjour cher visiteur !</p>";
} else {
    echo "<p style='text-align:center;'>Bonjour cher visiteur !</p>";
}
?>


<h1>Formulaire</h1>
<form action="" method="POST" enctype="multipart/form-data">
    <input type="text" name="nom" placeholder="Entrez votre Nom" required><br>
    <input type="text" name="prenom" placeholder="Entrez votre Prénom" required><br>
    <input type="text" name="email" placeholder="Entrez votre Email" required><br>
    <input type="text" name="specialite" placeholder="Donnez votre spécialité" required><br>
    <input type="password" name="password" value="<?php echo htmlspecialchars($motDePasseGenere); ?>" readonly required><br>
    <select name="Sexe" required>
        <option value="M">Masculin</option>
        <option value="F">Féminin</option>
        <option value="A">Autre</option>
    </select><br>
    <input type="file" name="CV" accept=".pdf" required><br>
    <input type="submit" value="Envoyer"><br><br>
   <center> <a href="data.php">Voir la liste des inscrits</a></center>
</form>
    
</body>
</html>

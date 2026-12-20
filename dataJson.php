<?php
       // Démarrage de la session (slide 122).
       session_start();

       // Récupération du tableau associatif (slide 64).
       $persons = $_SESSION['persons'];

       // Calcul du nombre de lignes (fonction native, slide 130).
       $lignes = count($persons);

       // Initialisation du total.
       $points = 0;

       // Parcours du tableau avec foreach (slide 69).
       foreach ($persons as $person) {
          $points += $person['points'];
       }

       // Conversion des données PHP au format JSON (slide 132).
       $json = json_encode([
           "persons" => $persons,
           "lignes" => $lignes,
           "points" => $points
       ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

       header('Content-Type: text/html; charset=utf-8');
       ?>

<!--Affichage du contenu JSON dans une page HTML-->
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <title>Fichier JSON</title>
    </head>
    <body>
        <!-- Mettre le contenu JSON dans un container blanc et lui ajouter le bouton retour vers la page index -->
        <!-- Affichage du contenu JSON dans une balise <pre> pour conserver la mise en forme, slide de reference 131 et 132 -->
        <div class="container">
            <pre><?php echo htmlspecialchars($json, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
            <button type="button" class="btn retour" onclick="window.location.href='index.php';">Retour</button>
        </div>
    </body>
</html>
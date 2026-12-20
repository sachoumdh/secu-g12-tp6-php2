
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter une personne</title>
</head>
<body>

    <!-- Structure d'un formulaire HTML : slides 90-92 -->
    <form action="addPerson.php" method="POST">

        <!-- Champ de saisie : slide 82 -->
        <label>Nom :</label>
        <input type="text" name="nom" required>

        <br><br>

        <!-- Champ de saisie : slide 82 -->
        <label>Prénom :</label>
        <input type="text" name="prenom" required>

        <br><br>

        <!-- Champ de saisie : slide 82 -->
        <label>Points :</label>
        <input type="text" name="points" required>

        <br><br>


        <!-- Bouton de soumission : slide 93 -->
        <button type="submit" class="btn ajouter" name="action" value="add">Ajouter</button>
        <button type="button" class="btn annuler" onclick="window.location.href='index.php';">Annuler</button>

    </form>

</body>
</html>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Supprimer une personne</title>
</head>
<body>

    <!-- Structure d'un formulaire HTML : slides 90-92 -->
    <form action="deletePerson.php" method="POST">

        <!-- Champ de saisie : slide 82 -->
        <label>ID :</label>
        <input type="text" name="id" required>

        <br><br>


        <!-- Bouton de soumission : slide 93 -->
        <button type="submit" class="btn supprimer" name="action" value="delete">Supprimer</button>
        <button type="button" class="btn annuler" onclick="window.location.href='index.php';">Annuler</button>

    </form>

</body>
</html>

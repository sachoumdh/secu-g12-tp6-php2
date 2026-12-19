
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>

    <h2>Supprimer une personne</h2>

    <!-- Structure d'un formulaire HTML : slides 90-92 -->
    <form action="deletePerson.php" method="POST">

        <!-- Champ de saisie : slide 82 -->
        <label>ID :</label>
        <input type="text" name="id" required>

        <br><br>


        <!-- Bouton de soumission : slide 93 -->
        <button type="submit" name="action" value="delete">Supprimer</button>
        <button type="button" onclick="window.location.href='index.php';">Annuler</button>

    </form>

    <a href="index.php">Retour</a>

</body>
</html>

<?php
// Démarrager la session, slide de reference 125
session_start();

// Vérifier la réception des données envoyées avec POST, slide de reference 76
if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['points'])) {

    // Elimination des espaces (blanc) au début et à la fin de la phrase/mot en utiliant trim, slide de reference 130
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);

    // Conversion des points en entier, slide de reference 130
    $points = (int) trim($_POST['points']);

    // Verification des points si ils sont positifs ou nuls + les champs nom et prenom ne doivent pas etre vides
    if (strlen($nom) > 0 && strlen($prenom) > 0 && $points >= 0) {

        // Création tableau, slide de reference 76, et compteur d'identifiants, slide de reference 125
        if (!isset($_SESSION['persons'])) {
            $_SESSION['persons'] = array();
        }

        // Récupérer l'identifiant puis mettre à jour le compteur, slide de reference 125
        if (!isset($_SESSION['next_id'])) {
            $_SESSION['next_id'] = 1;
        }

        $id = $_SESSION['next_id'];
        $_SESSION['next_id']++;

        // Ajouter la nouvelle personne dans un tableau associatif, slide de reference 64
        $_SESSION['persons'][$id] = array(
            "id" => $id,
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => $points
        );
    }
}

// Redirection vers la page principale
header("Location: index.php");
exit;
?>
<?php
// Démarrage de la session (slide 122).
session_start();

// Vérification que la demande concerne bien une suppression.
// Annuler utilise maintenant un bouton sans soumission du formulaire.
if (!isset($_POST['action']) || $_POST['action'] !== 'delete') {
    header("Location: index.php");
    exit;
}

// Vérification que l'identifiant a été envoyé en POST
// (variables superglobales : slides 12 et 82).
if (isset($_POST['id'])) {
    $id = trim($_POST['id']);

    // Validation côté serveur : l'identifiant doit être un entier positif.
    if (
        filter_var($id, FILTER_VALIDATE_INT) !== false &&
        (int) $id > 0 &&
        isset($_SESSION['persons']) &&
        array_key_exists((int) $id, $_SESSION['persons'])
    ) {
        // Suppression d'une personne du tableau associatif (slide 130).
        unset($_SESSION['persons'][(int) $id]);
    }
}

// Redirection vers la page principale (slide 125).
header("Location: index.php");
exit;
?>
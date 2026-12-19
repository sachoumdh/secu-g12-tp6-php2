<?php
// Démarrage de la session (slide 122).
session_start();

// Vérification que les données ont été envoyées avec la méthode POST
// (variables superglobales : slides 12 et 82).
if (
    isset($_POST['nom'], $_POST['prenom'], $_POST['points'])
) {
    // Suppression des espaces inutiles au début et à la fin (slide 130).
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $points = trim($_POST['points']);

    // Validation côté serveur : les champs ne doivent pas être vides.
    if (
        $nom !== '' &&
        $prenom !== '' &&
        filter_var($points, FILTER_VALIDATE_INT) !== false &&
        (int) $points >= 0
    ) {
        // Création du tableau de personnes si la session ne le contient pas.
        // Fonction native isset() (slide 130).
        if (!isset($_SESSION['persons'])) {
            $_SESSION['persons'] = [];
        }

        // Recherche du prochain identifiant disponible.
        // Fonction native max() (slide 130).
        $ids = array_keys($_SESSION['persons']);
        $id = empty($ids) ? 1 : max($ids) + 1;

        // Ajout de la nouvelle personne au tableau associatif (slide 64).
        $_SESSION['persons'][$id] = [
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => (int) $points
        ];
    }
}

// Redirection vers la page principale (slide 125).
header("Location: index.php");
exit;
?>
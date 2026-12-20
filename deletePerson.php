<?php
// Démarrer la session, slide de reference 125
session_start();

// Vérifier que c'est le bouton supprimer qui a été cliqué et non annuler
if (isset($_POST['action']) && $_POST['action'] == 'delete') {

    // Vérifier que l'identifiant a été envoyé avec POST, slide de reference 76 
    if (isset($_POST['id'])) {

        // Elimination des espaces et conversion en entier avec trim et int, slide de reference 130
        $id = (int) trim($_POST['id']);

        // Verifier si le id positif + tableau existant + clé existante slide de reference 65
        if ($id > 0 && isset($_SESSION['persons']) && array_key_exists($id, $_SESSION['persons'])) {

            // Cree un tableau vide pour stocker les personnes restantes après la suppression
            $personnes_restantes = array();

            // Parcours avec clé et valeur avec la boucle foreach, slide de reference 69
            foreach ($_SESSION['persons'] as $cle => $personne) {

                // On garde toutes les personnes sauf celle à supprimer
                if ($cle != $id) {
                    // Ajout par clé dans un tableau associatif , slide de reference 64
                    $personnes_restantes[$cle] = $personne;
                }
            }

            // Remplacement du tableau dans la session, slide de reference 125
            $_SESSION['persons'] = $personnes_restantes;
        }
    }
}

// Redirection vers la page principale
header("Location: index.php");
exit;
?>
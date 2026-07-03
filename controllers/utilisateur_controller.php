<?php
require_once __DIR__ . '/../models/utilisateur_model.php';

/**
 * Traite l'inscription d'un nouvel utilisateur.
 * @return void
 */
function traiterInscription() {
    $erreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom']);
        $nomUtilisateur = trim($_POST['nom_utilisateur']);
        $motDePasse = $_POST['mot_de_passe'];
        $dateNaissance = $_POST['date_naissance'];

        if ($nom === '' || $nomUtilisateur === '' || $motDePasse === '' || $dateNaissance === '') {
            $erreur = 'Tous les champs sont obligatoires.';
        } elseif (nomUtilisateurExiste($nomUtilisateur)) {
            $erreur = "Ce nom d'utilisateur est déjà pris.";
        } else {
            creerUtilisateur($nom, $nomUtilisateur, $motDePasse, $dateNaissance);
            header('Location: /connexion.php?inscription=succes');
            exit;
        }
    }

    require __DIR__ . '/../views/inscription.php';
}

/**
 * Traite la connexion d'un utilisateur.
 * @return void
 */
function traiterConnexion() {
    $erreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nomUtilisateur = trim($_POST['nom_utilisateur']);
        $motDePasse = $_POST['mot_de_passe'];

        $utilisateur = verifierLogin($nomUtilisateur, $motDePasse);

        if ($utilisateur) {
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['nom'] = $utilisateur['nom'];
            header('Location: /index.php');
            exit;
        }

        $erreur = "Nom d'utilisateur ou mot de passe invalide.";
    }

    require __DIR__ . '/../views/connexion.php';
}

/**
 * Déconnecte l'utilisateur courant.
 * @return void
 */
function traiterDeconnexion() {
    session_unset();
    session_destroy();
    header('Location: /index.php');
    exit;
}

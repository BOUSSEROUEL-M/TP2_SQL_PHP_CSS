<?php
require_once __DIR__ . '/../models/article_model.php';

/**
 * Affiche la page d'accueil avec la liste de tous les articles.
 * @return void
 */
function afficherAccueil() {
    $articles = listerArticles();
    require __DIR__ . '/../views/accueil.php';
}

/**
 * Traite la création d'un nouvel article. Requiert d'être connecté.
 * @return void
 */
function traiterCreationArticle() {
    exigerConnexion();
    $erreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = trim($_POST['titre']);
        $contenu = trim($_POST['contenu']);

        if ($titre === '' || $contenu === '') {
            $erreur = 'Le titre et le contenu sont obligatoires.';
        } else {
            creerArticle($titre, $contenu, $_SESSION['utilisateur_id']);
            header('Location: /index.php');
            exit;
        }
    }

    require __DIR__ . '/../views/articles/creer.php';
}

/**
 * Traite la modification d'un article existant. Seul le propriétaire peut modifier.
 * @return void
 */
function traiterModificationArticle() {
    exigerConnexion();
    $id = $_GET['id'];
    $article = obtenirArticle($id);
    $erreur = '';

    if (!$article || $article['utilisateur_id'] != $_SESSION['utilisateur_id']) {
        header('Location: /index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = trim($_POST['titre']);
        $contenu = trim($_POST['contenu']);

        if ($titre === '' || $contenu === '') {
            $erreur = 'Le titre et le contenu sont obligatoires.';
        } else {
            modifierArticle($id, $titre, $contenu, $_SESSION['utilisateur_id']);
            header('Location: /index.php');
            exit;
        }
    }

    require __DIR__ . '/../views/articles/modifier.php';
}

/**
 * Traite la suppression d'un article. Seul le propriétaire peut effacer.
 * @return void
 */
function traiterSuppressionArticle() {
    exigerConnexion();
    $id = $_GET['id'];
    effacerArticle($id, $_SESSION['utilisateur_id']);
    header('Location: /index.php');
    exit;
}

/**
 * Redirige vers la connexion si l'utilisateur n'est pas authentifié.
 * @return void
 */
function exigerConnexion() {
    if (!isset($_SESSION['utilisateur_id'])) {
        header('Location: /connexion.php');
        exit;
    }
}

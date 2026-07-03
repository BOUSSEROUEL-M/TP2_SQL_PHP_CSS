<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Retourne tous les articles avec le nom de l'auteur, du plus récent au plus vieux.
 * @return array
 */
function listerArticles() {
    $pdo = obtenirConnexion();
    $requete = $pdo->query(
        'SELECT forum.id, forum.titre, forum.article, forum.date_publication,
                utilisateur.id AS utilisateur_id, utilisateur.nom AS auteur
         FROM forum
         JOIN utilisateur ON forum.utilisateur_id = utilisateur.id
         ORDER BY forum.date_publication DESC'
    );
    return $requete->fetchAll();
}

/**
 * Retourne un article par son id.
 * @param number $id
 * @return object
 */
function obtenirArticle($id) {
    $pdo = obtenirConnexion();
    $requete = $pdo->prepare('SELECT * FROM forum WHERE id = :id');
    $requete->execute(['id' => $id]);
    return $requete->fetch();
}

/**
 * Crée un nouvel article associé à un utilisateur.
 * @param string $titre
 * @param string $contenu
 * @param number $utilisateurId
 * @return boolean
 */
function creerArticle($titre, $contenu, $utilisateurId) {
    $pdo = obtenirConnexion();
    $requete = $pdo->prepare(
        'INSERT INTO forum (titre, article, utilisateur_id)
         VALUES (:titre, :article, :utilisateur_id)'
    );

    return $requete->execute([
        'titre' => $titre,
        'article' => $contenu,
        'utilisateur_id' => $utilisateurId,
    ]);
}

/**
 * Modifie un article, seulement si le propriétaire correspond.
 * @param number $id
 * @param string $titre
 * @param string $contenu
 * @param number $utilisateurId
 * @return boolean
 */
function modifierArticle($id, $titre, $contenu, $utilisateurId) {
    $pdo = obtenirConnexion();
    $requete = $pdo->prepare(
        'UPDATE forum SET titre = :titre, article = :article
         WHERE id = :id AND utilisateur_id = :utilisateur_id'
    );

    return $requete->execute([
        'titre' => $titre,
        'article' => $contenu,
        'id' => $id,
        'utilisateur_id' => $utilisateurId,
    ]);
}

/**
 * Efface un article, seulement si le propriétaire correspond.
 * @param number $id
 * @param number $utilisateurId
 * @return boolean
 */
function effacerArticle($id, $utilisateurId) {
    $pdo = obtenirConnexion();
    $requete = $pdo->prepare('DELETE FROM forum WHERE id = :id AND utilisateur_id = :utilisateur_id');
    return $requete->execute(['id' => $id, 'utilisateur_id' => $utilisateurId]);
}

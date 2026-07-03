<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Vérifie si un nom d'utilisateur existe déjà.
 * @param string $nomUtilisateur
 * @return boolean
 */
function nomUtilisateurExiste($nomUtilisateur) {
    $pdo = obtenirConnexion();
    $requete = $pdo->prepare('SELECT id FROM utilisateur WHERE nom_utilisateur = :nom_utilisateur');
    $requete->execute(['nom_utilisateur' => $nomUtilisateur]);
    return $requete->fetch() !== false;
}

/**
 * Crée un nouvel utilisateur avec mot de passe salé et crypté.
 * @param string $nom
 * @param string $nomUtilisateur
 * @param string $motDePasse
 * @param string $dateNaissance
 * @return boolean
 */
function creerUtilisateur($nom, $nomUtilisateur, $motDePasse, $dateNaissance) {
    $pdo = obtenirConnexion();
    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

    $requete = $pdo->prepare(
        'INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance)
         VALUES (:nom, :nom_utilisateur, :mot_de_passe, :date_naissance)'
    );

    return $requete->execute([
        'nom' => $nom,
        'nom_utilisateur' => $nomUtilisateur,
        'mot_de_passe' => $hash,
        'date_naissance' => $dateNaissance,
    ]);
}

/**
 * Vérifie les identifiants de connexion d'un utilisateur.
 * @param string $nomUtilisateur
 * @param string $motDePasse
 * @return object
 */
function verifierLogin($nomUtilisateur, $motDePasse) {
    $pdo = obtenirConnexion();
    $requete = $pdo->prepare('SELECT * FROM utilisateur WHERE nom_utilisateur = :nom_utilisateur');
    $requete->execute(['nom_utilisateur' => $nomUtilisateur]);
    $utilisateur = $requete->fetch();

    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        return $utilisateur;
    }

    return null;
}

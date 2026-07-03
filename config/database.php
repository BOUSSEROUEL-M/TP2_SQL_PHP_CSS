<?php

/**
 * Retourne une connexion PDO à la base de données.
 * @return object
 */
function obtenirConnexion() {
    $hote = 'localhost';
    $baseDeDonnees = 'forum_maisonneuve';
    $utilisateur = 'root';
    $motDePasse = '';

    $dsn = "mysql:host=$hote;dbname=$baseDeDonnees;charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        return new PDO($dsn, $utilisateur, $motDePasse, $options);
    } catch (PDOException $e) {
        die('Erreur de connexion à la base de données: ' . $e->getMessage());
    }
}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Forum Collège Maisonneuve</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <h1>Forum de discussion - Collège Maisonneuve</h1>
        <nav>
            <a href="/index.php">Accueil</a>
            <?php if (isset($_SESSION['utilisateur_id'])): ?>
                <a href="/articles/creer.php">Nouvel article</a>
                <span class="bienvenue">Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?></span>
                <a href="/deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a href="/connexion.php">Connexion</a>
                <a href="/inscription.php">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>

<?php require __DIR__ . '/inc/header.php'; ?>

<h2>Connexion</h2>

<?php if (!empty($erreur)): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<?php if (isset($_GET['inscription']) && $_GET['inscription'] === 'succes'): ?>
    <p class="succes">Inscription réussie. Vous pouvez maintenant vous connecter.</p>
<?php endif; ?>

<form method="POST" action="/connexion.php" class="formulaire">
    <label for="nom_utilisateur">Nom d'utilisateur</label>
    <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte? <a href="/inscription.php">Inscrivez-vous</a></p>

<?php require __DIR__ . '/inc/footer.php'; ?>

<?php require __DIR__ . '/inc/header.php'; ?>

<h2>Créer un compte</h2>

<?php if (!empty($erreur)): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="/inscription.php" class="formulaire">
    <label for="nom">Nom complet</label>
    <input type="text" id="nom" name="nom" required>

    <label for="nom_utilisateur">Nom d'utilisateur</label>
    <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <label for="date_naissance">Date de naissance</label>
    <input type="date" id="date_naissance" name="date_naissance" required>

    <button type="submit">S'inscrire</button>
</form>

<p>Déjà un compte? <a href="/connexion.php">Connectez-vous</a></p>

<?php require __DIR__ . '/inc/footer.php'; ?>

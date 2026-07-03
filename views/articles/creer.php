<?php require __DIR__ . '/../inc/header.php'; ?>

<h2>Nouvel article</h2>

<?php if (!empty($erreur)): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="/articles/creer.php" class="formulaire">
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" required>

    <label for="contenu">Contenu</label>
    <textarea id="contenu" name="contenu" rows="6" required></textarea>

    <button type="submit">Publier</button>
</form>

<?php require __DIR__ . '/../inc/footer.php'; ?>

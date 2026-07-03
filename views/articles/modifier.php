<?php require __DIR__ . '/../inc/header.php'; ?>

<h2>Modifier l'article</h2>

<?php if (!empty($erreur)): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="/articles/modifier.php?id=<?= $article['id'] ?>" class="formulaire">
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($article['titre']) ?>" required>

    <label for="contenu">Contenu</label>
    <textarea id="contenu" name="contenu" rows="6" required><?= htmlspecialchars($article['article']) ?></textarea>

    <button type="submit">Enregistrer</button>
</form>

<?php require __DIR__ . '/../inc/footer.php'; ?>

<?php require __DIR__ . '/inc/header.php'; ?>

<h2>Articles du forum</h2>

<?php if (empty($articles)): ?>
    <p>Aucun article pour le moment.</p>
<?php else: ?>
    <div class="liste-articles">
        <?php foreach ($articles as $article): ?>
            <article class="article-card">
                <h3><?= htmlspecialchars($article['titre']) ?></h3>
                <p class="meta">
                    Par <?= htmlspecialchars($article['auteur']) ?>
                    le <?= htmlspecialchars($article['date_publication']) ?>
                </p>
                <p><?= nl2br(htmlspecialchars($article['article'])) ?></p>

                <?php if (isset($_SESSION['utilisateur_id']) && $_SESSION['utilisateur_id'] == $article['utilisateur_id']): ?>
                    <div class="actions">
                        <a href="/articles/modifier.php?id=<?= $article['id'] ?>">Modifier</a>
                        <a href="/articles/effacer.php?id=<?= $article['id'] ?>"
                           onclick="return confirm('Effacer cet article?');">Effacer</a>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>

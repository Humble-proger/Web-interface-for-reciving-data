<h2>News</h2>
<div class="news-container">
    <?php foreach ($news['articles'] as $article): ?>
        <div class="news-item">
            <h4><?= $article['title']; ?></h4>
            <p><?= $article['description']; ?></p>
            <a href="<?= $article['url']; ?>" target="_blank">Read more</a>
            <p>Published at: <?= $article['publishedAt']; ?></p>
            <p>Author: <?= $article['author'] ?? 'Unknown'; ?></p>
        </div>
    <?php endforeach; ?>
</div>
<?php
require_once __DIR__ . '/../includes/db.php';

$stmt = $pdo->query("
    SELECT 
        a.title,
        a.slug,
        a.cover_image,
        a.created_at
    FROM articles a
    ORDER BY a.created_at DESC
");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Travel Blog</title>
    <link rel="stylesheet" href="/travel-blog/public/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="home">

    <div class="hero">
    <div class="hero-content">
        <h1>Explore. Dream. Discover.</h1>
        <p>A travel blog with beautiful destinations and real experiences.</p>
        <a href="#articles" class="btn">Start Exploring</a>
    </div>
</div>

    <section class="latest-articles" id="latest">
        <h2>Latest Articles</h2>

        <div class="articles-grid">
            <?php foreach ($articles as $article): ?>
                <div class="article-card">
                    <h3><?= htmlspecialchars($article['title']) ?></h3>
                    <a href="article.php?slug=<?= htmlspecialchars($article['slug']) ?>">
                        Read more →
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</main>

</body>
</html>

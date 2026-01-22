<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';


$destinationId = $_GET['id'] ?? null;

if (!$destinationId) {
    http_response_code(404);
    echo "Destination not found.";
    exit;
}


$stmt = $pdo->prepare("
    SELECT id, name, description
    FROM destinations
    WHERE id = ?
");
$stmt->execute([$destinationId]);
$destination = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$destination) {
    http_response_code(404);
    echo "Destination not found.";
    exit;
}


$stmtArticles = $pdo->prepare("
    SELECT a.id, a.title, a.slug
    FROM articles a
    JOIN article_destinations ad ON ad.article_id = a.id
    WHERE ad.destination_id = ?
    ORDER BY a.created_at DESC
");
$stmtArticles->execute([$destinationId]);
$articles = $stmtArticles->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($destination['name']) ?></title>
    <link rel="stylesheet" href="/travel-blog/public/css/style.css">
</head>

<body>

<div class="container">

    <h1><?= htmlspecialchars($destination['name']) ?></h1>

    <?php if (!empty($destination['description'])): ?>
        <p><?= nl2br(htmlspecialchars($destination['description'])) ?></p>
    <?php endif; ?>

    <hr>

    <h2>Articles about <?= htmlspecialchars($destination['name']) ?></h2>

    <?php if (empty($articles)): ?>
        <p>No articles yet for this destination.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($articles as $article): ?>
                <li>
                    <a href="/travel-blog/public/article.php?slug=<?= htmlspecialchars($article['slug']) ?>">
                        <?= htmlspecialchars($article['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>

</body>
</html>

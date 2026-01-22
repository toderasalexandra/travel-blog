<?php
require_once __DIR__ . '/../includes/db.php';

$slug=$_GET['slug'] ?? null;
if (!$slug) {
    header("Location: /travel-blog/public/404.php");
    exit;
}



$stmt = $pdo->prepare( "
    SELECT
        a.*,
        d.name AS destination_name,
        c.name AS category_name
    FROM articles a
     LEFT JOIN destinations d ON a.destination_id=d.id
     LEFT JOIN categories c ON a.category_id=c.id
    WHERE a.slug= ?
    ");

    $stmt->execute([$slug]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$article) {
    header("Location: /travel-blog/public/404.php");
    exit;
}
        

    $stmtDest = $pdo->prepare( "
        SELECT d.*
        FROM destinations d
        JOIN article_destinations ad ON ad.destination_id = d.id
        WHERE ad.article_id = ?
        "); 
        $stmtDest->execute([$article['id']]);
        $destinations = $stmtDest->fetchAll(PDO::FETCH_ASSOC);
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title><?=htmlspecialchars($article['title']) ?> </title>

        <link rel="stylesheet" href="/travel-blog/public/css/style.css">
    </head>

     


    <body>

    


    <?php include __DIR__ . '/../includes/header.php'; ?>
   <?php if (!empty($article['cover_image'])): ?>
    <div class="article-cover">
        <img 
            src="/<?= htmlspecialchars($article['cover_image']) ?>" 
            alt="<?= htmlspecialchars($article['title']) ?>">
    </div>
<?php endif; ?>

    <div class="container">

        <h1 class="article-title">
            <?= htmlspecialchars($article['title']) ?>
        </h1>

       
    <?php if (!empty($article['image'])): ?>
    <img 
        src="/travel-blog/public/uploads/<?= htmlspecialchars($article['image']) ?>"
        alt="<?= htmlspecialchars($article['title']) ?>"
        style="max-width:800px; display:block; margin:20px auto;"
    >
<?php endif; ?>

        <div class="article-meta">
    <span>
        <strong>Category:</strong>
        <?= htmlspecialchars($article['category_name']) ?>
    </span>
</div>

        <div class="article-content">
            <?= $article['content'] ?>

            <?php if (!empty($destinations)): ?>
    <div class="article-destinations">
        <h2>Destinations in this article</h2>

        <ul>
            <?php foreach ($destinations as $dest): ?>
                <li>
                    <?= htmlspecialchars($dest['name']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
        </div>

        

    </div>



    </body>
    </html>

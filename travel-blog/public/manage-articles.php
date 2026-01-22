<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();


if (isAdmin()) {
    $stmt = $pdo->query("
        SELECT a.id, a.title, a.user_id, u.name AS author_name
        FROM articles a
        JOIN users u ON a.user_id = u.id
        ORDER BY a.created_at DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT a.id, a.title, a.user_id, u.name AS author_name
        FROM articles a
        JOIN users u ON a.user_id = u.id
        WHERE a.user_id = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$_SESSION['user']['id']]);
}

$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Articles</title>
    <link rel="stylesheet" href="css/admin.css">

</head>


<body>

   <div class="admin-form">

    <h1>Manage articles</h1>


<table border="1" cellpadding="8">
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($articles as $article): ?>
        <tr>
            <td><?= htmlspecialchars($article['title']) ?></td>
            <td><?= htmlspecialchars($article['author_name']) ?></td>
            <td>
                <form method="post" action="delete-article.php" style="display:inline;">
                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                    <button type="submit" onclick="return confirm('Delete this article?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p><a href="dashboard.php">Back to dashboard</a></p>

    </div>
</body>
</html>

<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();

if (!isset($_POST['article_id'])) {
    die('Invalid request');
}

$articleId = (int) $_POST['article_id'];

$stmt = $pdo->prepare("SELECT user_id FROM articles WHERE id = ?");
$stmt->execute([$articleId]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die('Article not found');
}


if (!isAdmin() && $article['user_id'] !== $_SESSION['user']['id']) {
    die('Access denied');
}


$stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
$stmt->execute([$articleId]);

header('Location: manage-articles.php');
exit;

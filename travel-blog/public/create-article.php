<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title   = trim($_POST['title'] ?? '');
    $slug    = trim($_POST['slug'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $userId  = $_SESSION['user']['id'];

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            __DIR__ . '/uploads/' . $imageName
        );
    }

    $stmt = $pdo->prepare("
        INSERT INTO articles (title, slug, content, user_id, image)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([$title, $slug, $content, $userId, $imageName]);

    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Create article</title>
        <link rel="stylesheet" href="css/admin.css">

    </head>

    <body>

    <div class="admin-form">

    <h1>Create article</h1>


<form method="post" enctype= "multipart/form-data">
        <div> 
            <label>Title</label><br>
            <input type="text" name="title" required>
        </div>  
        <br>

        <div>
            <label>Slug</label><br>
            <input type="text" name="slug" required>
        </div>


        <div>
            <label>Content</label><br>
            <textarea name="content" rows="10" cols="60" required></textarea>
        </div>

        <label>Article image</label>
        <input type="file" name="image" required>

        <button type="submit">Create article</button>
</form>

<p><a href="dashboard.php">Back to dashboard</a><p>
</div>
</body>
<html>

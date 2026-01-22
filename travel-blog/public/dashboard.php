<?php
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/admin.css">


</head>

<body>
    <div class="admin-wrapper">

    <h1>Dashboard</h1>
    <p>Welcome! <?= htmlspecialchars($_SESSION['user']['role']) ?></p>

    <div class="admin-menu">

    <ul>
        <li><a href="index.php">View site</a></li>
         <li><a href="create-article.php">Create article</a></li>
         <li><a href="manage-articles.php">Manage articles</a></li>

        <?php if (isAdmin()): ?>
           
            <li><a href="manage-users.php">Manage users</a></li>

            <?php endif; ?>

            <li><a href="logout.php">Logout</a></li>

        </ul>

        </div>
        </div>

        </body>
        </html>

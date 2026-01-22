<?php
require_once __DIR__ . '/db.php';
session_start();


$regions = $pdo->query("
    SELECT id, name
    FROM regions
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);


$navDestinations = $pdo->query("
    SELECT id, name
    FROM destinations
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);


$navCategories = $pdo->query("
    SELECT id, name
    FROM categories
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<header class="site-header">
<nav class="main-nav">
<ul class="menu">

    <li><a href="/travel-blog/public/index.php">Home</a></li>
    <li><a href="/travel-blog/public/blog.php">Blog</a></li>

    
    <li class="has-dropdown">
        <a href="#">Regions ▾</a>
        <ul class="dropdown">
            <?php foreach ($regions as $region): ?>
                <li>
                    <a href="/travel-blog/public/region.php?id=<?= $region['id'] ?>">
                        <?= htmlspecialchars($region['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </li>

    
    <li class="has-dropdown">
    <a href="#">Destinations ▾</a>
    <ul class="dropdown">
        <?php foreach ($navDestinations as $dest): ?>
            <li>
                <a href="/travel-blog/public/destination.php?id=<?= $dest['id'] ?>">
                    <?= htmlspecialchars($dest['name']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</li>

<li class="has-dropdown">
    <a href="#">Categories ▾</a>
    <ul class="dropdown">
        <?php foreach ($navCategories as $cat): ?>
            <li>
                <a href="/travel-blog/public/category.php?id=<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</li>

    <li><a href="/travel-blog/public/about.php">About</a></li>
    <li><a href="/travel-blog/public/contact.php">Contact</a></li>

    <?php if (isset($_SESSION['user'])): ?>
        <li><a href="/travel-blog/public/dashboard.php">Dashboard</a></li>
        <li><a href="/travel-blog/public/logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="/travel-blog/public/login.php">Login</a></li>
        <li><a href="/travel-blog/public/register.php">Register</a></li>
    <?php endif; ?>

</ul>
</nav>
</header>

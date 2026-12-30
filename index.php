<?php
// Public home page. All text comes from the database.
require 'session.php';
require 'config.php';

$id = (int) ($_GET['id'] ?? 0);

$menu = $conn->query("SELECT id, title FROM pages WHERE place = 'menu' ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$sidebar = $conn->query("SELECT id, title FROM pages WHERE place = 'sidebar' ORDER BY id")->fetch_all(MYSQLI_ASSOC);

// If no page was chosen, open the first page of the menu
if ($id == 0 && count($menu) > 0) {
    $id = $menu[0]['id'];
}
$page = $conn->query("SELECT title, content FROM pages WHERE id = $id")->fetch_assoc();
$conn->close();

$title = $page ? htmlspecialchars($page['title']) : 'Page not found';
require 'head.php';
?>
<body class="site">
<header class="banner">
    <strong><?= htmlspecialchars($settings['site_name']) ?></strong>
</header>

<nav class="topnav">
    <?php foreach ($menu as $item) { ?>
        <a href="index.php?id=<?= $item['id'] ?>" <?= $item['id'] == $id ? 'class="current"' : '' ?>><?= htmlspecialchars($item['title']) ?></a>
    <?php } ?>
    <?php if (isLoggedIn()) { ?>
        <a href="dashboard.php">Dashboard</a>
    <?php } else { ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php } ?>
</nav>

<div class="columns">
    <aside>
        <h2>Help</h2>
        <?php foreach ($sidebar as $item) { ?>
            <a href="index.php?id=<?= $item['id'] ?>" <?= $item['id'] == $id ? 'class="current"' : '' ?>><?= htmlspecialchars($item['title']) ?></a>
        <?php } ?>
        <p class="price">Price per unit<b><?= $settings['price'] ?></b></p>
    </aside>

    <main class="card">
        <h1><?= $title ?></h1>
        <?php if ($page) { ?>
            <p><?= nl2br(htmlspecialchars($page['content'])) ?></p>
        <?php } ?>
    </main>
</div>

<footer><?= htmlspecialchars($settings['footer_text']) ?></footer>
</body>
</html>

<header class="menu">
    <a href="index.php"><strong><?= htmlspecialchars($settings['site_name']) ?></strong></a>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <?php if ($_SESSION['user_type'] == 'admin') { ?>
            <a href="users.php">Users</a>
            <a href="customers.php">Customers</a>
            <a href="bills.php">Bills</a>
            <a href="pages.php">Website</a>
        <?php } ?>
        <img class="photo" src="uploads/<?= $_SESSION['picture'] ?>" alt="My picture">
        <button id="logout">Logout</button>
    </nav>
</header>
<script src="js/script.js"></script>
<script>startTimer(<?= $session_time ?>);</script>

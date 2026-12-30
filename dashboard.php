<?php
require 'check.php';
$title = 'Dashboard';
require 'head.php';
?>
<body>
<?php require 'menu.php'; ?>
<main>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?></h1>

<?php if ($_SESSION['user_type'] == 'admin') { ?>

    <div class="totals">
        <div class="card"><p>Users</p><b id="users">0</b></div>
        <div class="card"><p>Customers</p><b id="customers">0</b></div>
        <div class="card"><p>Paid</p><b id="paid">0</b></div>
        <div class="card"><p>Unpaid</p><b id="unpaid">0</b></div>
    </div>

    <h2>Manage</h2>
    <div class="totals">
        <a class="card" href="users.php"><b>Users</b><p>Add, edit and delete accounts</p></a>
        <a class="card" href="customers.php"><b>Customers</b><p>Give each user a meter</p></a>
        <a class="card" href="bills.php"><b>Bills</b><p>Enter readings and payments</p></a>
        <a class="card" href="pages.php"><b>Website</b><p>Change the public pages and price</p></a>
    </div>

    <script>
    $.post('api.php', { action: 'getTotals' }, function (res) {
        $('#users').text(res.data.users);
        $('#customers').text(res.data.customers);
        $('#paid').text(res.data.paid);
        $('#unpaid').text(res.data.unpaid);
    }, 'json');
    </script>

<?php } else { ?>

    <h2>My bills</h2>
    <div class="card table">
        <table>
            <thead>
                <tr><th>Month</th><th>Meter</th><th>Previous</th><th>Current</th>
                    <th>Units</th><th>Price</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody id="list"></tbody>
        </table>
        <p id="empty"></p>
    </div>

    <script>
    $.post('api.php', { action: 'getMyBills' }, function (res) {
        if (res.data.length == 0) $('#empty').text('You have no bills yet.');

        res.data.forEach(function (bill) {
            var row = $('<tr>').appendTo('#list');
            addCell(row, months[bill.bill_month] + ' ' + bill.bill_year);
            addCell(row, bill.meter_no);
            addCell(row, bill.previous_reading);
            addCell(row, bill.current_reading);
            addCell(row, bill.units);
            addCell(row, bill.price);
            addCell(row, bill.total);
            addStatus(row, bill.status);
        });
    }, 'json');
    </script>

<?php } ?>
</main>
</body>
</html>

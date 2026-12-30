<?php
require 'check_admin.php';
$title = 'Bills';
require 'head.php';
?>
<body>
<?php require 'menu.php'; ?>
<main>
    <h1>Bills</h1>

    <form id="billForm" class="card fields">
        <input type="hidden" id="id" name="id">
        <div>
            <label for="customer_id">Customer</label>
            <select id="customer_id" name="customer_id" required></select>
        </div>
        <div>
            <label for="bill_month">Month</label>
            <select id="bill_month" name="bill_month">
                <?php for ($i = 1; $i <= 12; $i++) { ?>
                    <option value="<?= $i ?>" <?= $i == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $i, 1)) ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="bill_year">Year</label>
            <input type="number" id="bill_year" name="bill_year" value="<?= date('Y') ?>" min="2000" max="2100" required>
        </div>
        <div>
            <label for="previous">Previous reading</label>
            <input type="number" id="previous" readonly>
        </div>
        <div>
            <label for="current_reading">Current reading</label>
            <input type="number" id="current_reading" name="current_reading" min="0" required>
        </div>
        <div class="buttons">
            <button type="submit" id="submit">Save bill</button>
            <button type="reset" class="light">Reset</button>
        </div>
        <p id="preview"></p>
    </form>
    <p id="msg"></p>

    <div class="card table">
        <table>
            <thead>
                <tr><th>Customer</th><th>Meter</th><th>Month</th><th>Previous</th><th>Current</th>
                    <th>Units</th><th>Price</th><th>Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody id="list"></tbody>
        </table>
    </div>
</main>

<script>
var newPrice = <?= $settings['price'] ?>; // price for new bills
var price = newPrice;

function loadPage() {
    // Customers for the select box
    $.post('api.php', { action: 'getCustomers' }, function (res) {
        $('#customer_id').empty().append('<option value="">Choose a customer</option>');
        res.data.forEach(function (customer) {
            $('<option>').val(customer.id).text(customer.fullname + ' - ' + customer.meter_no)
                .attr('data-reading', customer.last_reading).appendTo('#customer_id');
        });
    }, 'json');

    // Bills for the table
    $.post('api.php', { action: 'getBills' }, function (res) {
        $('#list').empty();
        res.data.forEach(function (bill) {
            var row = $('<tr>').appendTo('#list');
            addCell(row, bill.fullname);
            addCell(row, bill.meter_no);
            addCell(row, months[bill.bill_month] + ' ' + bill.bill_year);
            addCell(row, bill.previous_reading);
            addCell(row, bill.current_reading);
            addCell(row, bill.units);
            addCell(row, bill.price);
            addCell(row, bill.total);
            addStatus(row, bill.status);

            var cell = $('<td>').appendTo(row);
            if (bill.status == 'paid') return; // a paid bill cannot be changed

            addButton(cell, 'Pay', '', function () {
                if (!confirm('Mark this bill as paid?')) return;
                $.post('api.php', { action: 'payBill', id: bill.id }, finish, 'json');
            });
            addButton(cell, 'Edit', 'light', function () {
                $('#billForm')[0].reset();
                fillForm('#billForm', bill);
                $('#previous').val(bill.previous_reading);
                $('#customer_id, #bill_month, #bill_year').prop('disabled', true); // only the reading changes
                $('#submit').text('Update bill');
                price = bill.price;
                showPreview();
            });
            addButton(cell, 'Delete', 'delete', function () {
                if (!confirm('Delete this bill?')) return;
                $.post('api.php', { action: 'deleteBill', id: bill.id }, finish, 'json');
            });
        });
    }, 'json');
}

// Show the calculation while the admin is typing
function showPreview() {
    var previous = $('#previous').val();
    var current = $('#current_reading').val();
    var units = current - previous;

    if (previous != '' && current != '' && units >= 0) {
        $('#preview').text(units + ' units x ' + price + ' = ' + (units * price).toFixed(2));
    } else {
        $('#preview').text('Price per unit: ' + price);
    }
}

$('#customer_id').change(function () {
    $('#previous').val($(this).find('option:selected').attr('data-reading') || '');
    showPreview();
});
$('#current_reading').on('input', showPreview);

function finish(res) {
    showMessage(res);
    if (res.status) {
        $('#billForm')[0].reset();
        loadPage();
    }
}

// Reset also goes back from edit to add
$('#billForm').on('reset', function () {
    $('#id').val('');
    $('#customer_id, #bill_month, #bill_year').prop('disabled', false);
    $('#submit').text('Save bill');
    price = newPrice;
    $('#preview').text('Price per unit: ' + price);
});

$('#billForm').submit(function (e) {
    e.preventDefault();
    var action = $('#id').val() ? 'updateBill' : 'addBill';
    $.post('api.php', $(this).serialize() + '&action=' + action, finish, 'json');
});

showPreview();
loadPage();
</script>
</body>
</html>

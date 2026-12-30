<?php
require 'check_admin.php';
$title = 'Customers';
require 'head.php';
?>
<body>
<?php require 'menu.php'; ?>
<main>
    <h1>Customers</h1>

    <form id="customerForm" class="card fields">
        <input type="hidden" id="id" name="id">
        <div>
            <label for="user_id">User</label>
            <select id="user_id" name="user_id" required></select>
        </div>
        <div>
            <label for="meter_no">Meter number</label>
            <input type="text" id="meter_no" name="meter_no" maxlength="30" required>
        </div>
        <div>
            <label for="address">Address</label>
            <input type="text" id="address" name="address" maxlength="150" required>
        </div>
        <div>
            <label for="last_reading">Meter reading now</label>
            <input type="number" id="last_reading" name="last_reading" min="0" value="0" required>
        </div>
        <div class="buttons">
            <button type="submit" id="submit">Add customer</button>
            <button type="reset" class="light">Reset</button>
        </div>
    </form>
    <p id="msg"></p>

    <div class="card table">
        <table>
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Meter</th><th>Address</th><th>Last reading</th><th></th></tr>
            </thead>
            <tbody id="list"></tbody>
        </table>
    </div>
</main>

<script>
function loadPage() {
    // Users without a meter, for the select box
    $.post('api.php', { action: 'getNewUsers' }, function (res) {
        $('#user_id').empty().append('<option value="">Choose a user</option>');
        res.data.forEach(function (user) {
            $('<option>').val(user.id).text(user.fullname).appendTo('#user_id');
        });
    }, 'json');

    // Customers for the table
    $.post('api.php', { action: 'getCustomers' }, function (res) {
        $('#list').empty();
        res.data.forEach(function (customer) {
            var row = $('<tr>').appendTo('#list');
            addCell(row, customer.fullname);
            addCell(row, customer.phone);
            addCell(row, customer.meter_no);
            addCell(row, customer.address);
            addCell(row, customer.last_reading);

            var cell = $('<td>').appendTo(row);
            addButton(cell, 'Edit', 'light', function () {
                $('#customerForm')[0].reset();
                fillForm('#customerForm', customer);
                $('#user_id option:first').text(customer.fullname);
                $('#user_id, #last_reading').prop('disabled', true); // these cannot be changed
                $('#submit').text('Update customer');
            });
            addButton(cell, 'Delete', 'delete', function () {
                if (!confirm('Delete this customer?')) return;
                $.post('api.php', { action: 'deleteCustomer', id: customer.id }, finish, 'json');
            });
        });
    }, 'json');
}

function finish(res) {
    showMessage(res);
    if (res.status) {
        $('#customerForm')[0].reset();
        loadPage();
    }
}

// Reset also goes back from edit to add
$('#customerForm').on('reset', function () {
    $('#id').val('');
    $('#user_id option:first').text('Choose a user');
    $('#user_id, #last_reading').prop('disabled', false);
    $('#submit').text('Add customer');
});

$('#customerForm').submit(function (e) {
    e.preventDefault();
    var action = $('#id').val() ? 'updateCustomer' : 'addCustomer';
    $.post('api.php', $(this).serialize() + '&action=' + action, finish, 'json');
});

loadPage();
</script>
</body>
</html>

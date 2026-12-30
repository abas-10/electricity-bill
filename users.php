<?php
require 'check_admin.php';
$title = 'Users';
$is_admin = true; // the admin can choose any user type and status
require 'head.php';
?>
<body>
<?php require 'menu.php'; ?>
<main>
    <h1>Users</h1>

    <form id="userForm" class="card fields">
        <?php require 'user_fields.php'; ?>
        <div class="buttons">
            <button type="submit" id="submit">Add user</button>
            <button type="reset" class="light">Reset</button>
        </div>
    </form>
    <p id="msg"></p>

    <div class="card table">
        <table>
            <thead>
                <tr><th>ID</th><th></th><th>Name</th><th>Sex</th><th>Username</th><th>Phone</th>
                    <th>Email</th><th>Type</th><th>Status</th><th></th></tr>
            </thead>
            <tbody id="list"></tbody>
        </table>
    </div>
</main>

<script>
function loadPage() {
    $.post('api.php', { action: 'getUsers' }, function (res) {
        $('#list').empty();
        res.data.forEach(function (user) {
            var row = $('<tr>').appendTo('#list');
            addCell(row, user.id);
            var photo = $('<td>').appendTo(row);
            $('<img class="photo" alt="">').attr('src', 'uploads/' + user.picture).appendTo(photo);
            addCell(row, user.first_name + ' ' + user.last_name);
            addCell(row, user.sex);
            addCell(row, user.username);
            addCell(row, user.phone);
            addCell(row, user.email);
            addCell(row, user.user_type);
            addStatus(row, user.status);

            var cell = $('<td>').appendTo(row);
            addButton(cell, 'Edit', 'light', function () {
                $('#userForm')[0].reset();
                fillForm('#userForm', user);
                $('#password').prop('required', false).attr('placeholder', 'Empty = keep the old one');
                $('#submit').text('Update user');
            });
            addButton(cell, 'Delete', 'delete', function () {
                if (!confirm('Delete this user?')) return;
                $.post('api.php', { action: 'deleteUser', id: user.id }, finish, 'json');
            });
        });
    }, 'json');
}

function finish(res) {
    showMessage(res);
    if (res.status) {
        $('#userForm')[0].reset();
        loadPage();
    }
}

// Reset also goes back from edit to add
$('#userForm').on('reset', function () {
    $('#password').prop('required', true).attr('placeholder', '');
    $('#submit').text('Add user');
});

$('#userForm').submit(function (e) {
    e.preventDefault();
    sendForm(this, 'api.php', $('#id').val() ? 'updateUser' : 'addUser', finish);
});

loadPage();
</script>
</body>
</html>

<?php
require 'check_admin.php';
$title = 'Website';
require 'head.php';
?>
<body>
<?php require 'menu.php'; ?>
<main>
    <h1>Website</h1>
    <p id="msg"></p>

    <h2>Settings</h2>
    <form id="settingsForm" class="card fields">
        <div>
            <label for="site_name">Website name</label>
            <input type="text" id="site_name" name="site_name" maxlength="100" value="<?= htmlspecialchars($settings['site_name']) ?>" required>
        </div>
        <div>
            <label for="footer_text">Footer</label>
            <input type="text" id="footer_text" name="footer_text" maxlength="200" value="<?= htmlspecialchars($settings['footer_text']) ?>" required>
        </div>
        <div>
            <label for="price">Price per unit</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= $settings['price'] ?>" required>
        </div>
        <div class="buttons"><button type="submit">Update settings</button></div>
    </form>

    <h2>Pages</h2>
    <form id="pageForm" class="card fields">
        <input type="hidden" id="id" name="id">
        <div>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="100" required>
        </div>
        <div>
            <label for="place">Place</label>
            <select id="place" name="place">
                <option value="menu">Top menu</option>
                <option value="sidebar">Left sidebar</option>
            </select>
        </div>
        <div class="full">
            <label for="content">Content</label>
            <textarea id="content" name="content" rows="5" required></textarea>
        </div>
        <div class="buttons">
            <button type="submit" id="submit">Add page</button>
            <button type="reset" class="light">Reset</button>
        </div>
    </form>

    <div class="card table space">
        <table>
            <thead><tr><th>ID</th><th>Title</th><th>Place</th><th></th></tr></thead>
            <tbody id="list"></tbody>
        </table>
    </div>
</main>

<script>
function loadPage() {
    $.post('api.php', { action: 'getPages' }, function (res) {
        $('#list').empty();
        res.data.forEach(function (page) {
            var row = $('<tr>').appendTo('#list');
            addCell(row, page.id);
            addCell(row, page.title);
            addCell(row, page.place);

            var cell = $('<td>').appendTo(row);
            addButton(cell, 'Edit', 'light', function () {
                fillForm('#pageForm', page);
                $('#submit').text('Update page');
                $('#title').focus();
            });
            addButton(cell, 'Delete', 'delete', function () {
                if (!confirm('Delete this page?')) return;
                $.post('api.php', { action: 'deletePage', id: page.id }, finish, 'json');
            });
        });
    }, 'json');
}

function finish(res) {
    showMessage(res);
    window.scrollTo(0, 0);
    if (res.status) {
        $('#pageForm')[0].reset();
        loadPage();
    }
}

// Reset also goes back from edit to add
$('#pageForm').on('reset', function () {
    $('#id').val('');
    $('#submit').text('Add page');
});

$('#pageForm').submit(function (e) {
    e.preventDefault();
    var action = $('#id').val() ? 'updatePage' : 'addPage';
    $.post('api.php', $(this).serialize() + '&action=' + action, finish, 'json');
});

$('#settingsForm').submit(function (e) {
    e.preventDefault();
    $.post('api.php', $(this).serialize() + '&action=updateSettings', showMessage, 'json');
});

loadPage();
</script>
</body>
</html>

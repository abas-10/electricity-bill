// Functions used by all pages

var months = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July',
    'August', 'September', 'October', 'November', 'December'];

$('#logout').click(function () {
    $.post('auth.php', { action: 'logout' }, function () {
        window.location = 'login.php';
    }, 'json');
});

// When the session time finishes, open the login page with a message.
// Every request to the server starts the time again.
function startTimer(seconds) {
    var timer;
    function restart() {
        clearTimeout(timer);
        timer = setTimeout(function () {
            window.location = 'dashboard.php'; // check.php sees that the session expired
        }, (seconds + 2) * 1000);
    }
    restart();
    $(document).ajaxComplete(restart);
}

$(document).ajaxSuccess(function (e, request) {
    if (request.responseJSON && request.responseJSON.expired) {
        window.location = 'login.php?expired=1';
    }
});

$(document).ajaxError(function () {
    showMessage({ status: false, message: 'Something went wrong. Try again' });
});

// Show a message in green or red
function showMessage(res) {
    $('#msg').text(res.message).removeClass('good bad').addClass(res.status ? 'good' : 'bad');
}

// Send a form that can have a picture
function sendForm(form, url, action, done) {
    var data = new FormData(form);
    data.append('action', action);
    $.ajax({
        url: url, type: 'POST', data: data, dataType: 'json',
        processData: false, contentType: false, success: done
    });
}

// Put a table row back in the form, to edit it
function fillForm(form, data) {
    for (var name in data) {
        $(form).find('[name="' + name + '"]').val(data[name]);
    }
    window.scrollTo(0, 0);
}

// Add one cell to a table row
function addCell(row, text) {
    $('<td>').text(text).appendTo(row);
}

// Add a colored label (paid, unpaid, active, not active) to a table row
function addStatus(row, status) {
    var cell = $('<td>').appendTo(row);
    var color = (status == 'paid' || status == 'active') ? 'green' : 'yellow';
    $('<span>').addClass('status ' + color).text(status).appendTo(cell);
}

// Add a button to a table cell
function addButton(cell, text, css, click) {
    $('<button type="button">').text(text).addClass(css).appendTo(cell).click(click);
}

<?php
// Functions for the pages and settings tables (the public website)

function getPages($conn) {
    $rows = $conn->query("SELECT id, title, content, place FROM pages ORDER BY place, id")->fetch_all(MYSQLI_ASSOC);
    return ['status' => true, 'data' => $rows];
}

function addPage($conn) {
    $title = clean($conn, 'title');
    $content = clean($conn, 'content');
    $place = clean($conn, 'place') == 'sidebar' ? 'sidebar' : 'menu';

    if ($title == '' || $content == '') {
        return ['status' => false, 'message' => 'Enter the title and the content'];
    }
    return save($conn, "INSERT INTO pages (title, content, place)
                        VALUES ('$title', '$content', '$place')", 'Page added');
}

function updatePage($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $title = clean($conn, 'title');
    $content = clean($conn, 'content');
    $place = clean($conn, 'place') == 'sidebar' ? 'sidebar' : 'menu';

    if ($title == '' || $content == '') {
        return ['status' => false, 'message' => 'Enter the title and the content'];
    }
    return save($conn, "UPDATE pages SET title = '$title', content = '$content', place = '$place'
                        WHERE id = $id", 'Page updated');
}

function deletePage($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    return save($conn, "DELETE FROM pages WHERE id = $id", 'Page deleted');
}

function updateSettings($conn) {
    $site_name = clean($conn, 'site_name');
    $footer_text = clean($conn, 'footer_text');
    $price = (float) ($_POST['price'] ?? 0);

    if ($site_name == '' || $footer_text == '' || $price <= 0) {
        return ['status' => false, 'message' => 'Fill in all settings correctly'];
    }
    return save($conn, "UPDATE settings SET site_name = '$site_name', footer_text = '$footer_text',
                                            price = $price WHERE id = 1", 'Settings updated');
}

<?php
$mysqli = mysqli_connect('localhost', 'root', '1234', 'opentutorials');
if (!$mysqli) {
    die('DB 연결 실패: ' . mysqli_connect_error());
}

switch ($_GET['mode'] ?? '') {
    case 'insert':
        $title = mysqli_real_escape_string($mysqli, $_POST['title'] ?? '');
        $description = mysqli_real_escape_string($mysqli, $_POST['description'] ?? '');
        mysqli_query($mysqli, "INSERT INTO topic (title, description, created) VALUES ('{$title}', '{$description}', now())");
        header("Location: list.php");
        break;
    case 'delete':
        $id = mysqli_real_escape_string($mysqli, $_POST['id'] ?? '');
        mysqli_query($mysqli, "DELETE FROM topic WHERE id = {$id}");
        header("Location: list.php");
        break;
    case 'modify':
        $id = mysqli_real_escape_string($mysqli, $_POST['id'] ?? '');
        $title = mysqli_real_escape_string($mysqli, $_POST['title'] ?? '');
        $description = mysqli_real_escape_string($mysqli, $_POST['description'] ?? '');
        mysqli_query($mysqli, "UPDATE topic SET title = '{$title}', description = '{$description}' WHERE id = {$id}");
        header("Location: list.php?id={$id}");
        break;
}
?>

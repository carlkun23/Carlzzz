<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}
include 'includes/header.php';

$id = $_GET['id'];
$photos = json_decode(file_get_contents('photos.json'), true);

if (!isset($photos[$id])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $photos[$id]['title'] = $_POST['title'];
    $photos[$id]['description'] = $_POST['description'];
    file_put_contents('photos.json', json_encode($photos));
    header('Location: index.php');
    exit;
}

$photo = $photos[$id];
echo "<h1>Edit Photo</h1>";
echo "<form action='edit.php?id=$id' method='post'>";
echo "<input type='text' name='title' value='" . $photo['title'] . "' required>";
echo "<textarea name='description'>" . $photo['description'] . "</textarea>";
echo "<button type='submit'>Update</button>";
echo "</form>";
echo "<a href='index.php'>Back to Gallery</a>";

include 'includes/footer.php';
?>

<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$photos = json_decode(file_get_contents('photos.json'), true);

if (isset($photos[$id])) {
    unlink('assets/images/' . $photos[$id]['filename']);
    unset($photos[$id]);
    $photos = array_values($photos);
    file_put_contents('photos.json', json_encode($photos));
}

header('Location: index.php');
exit;
?>

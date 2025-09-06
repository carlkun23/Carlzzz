<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'guest') {
    echo json_encode(['success' => false]);
    exit;
}

$id = $_POST['id'] ?? null;
if ($id === null) {
    echo json_encode(['success' => false]);
    exit;
}

$photos = json_decode(file_get_contents('photos.json'), true);
if (isset($photos[$id])) {
    $photos[$id]['likes'] = ($photos[$id]['likes'] ?? 0) + 1;
    file_put_contents('photos.json', json_encode($photos));
    echo json_encode(['success' => true, 'likes' => $photos[$id]['likes']]);
} else {
    echo json_encode(['success' => false]);
}
?>

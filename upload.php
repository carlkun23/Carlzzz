<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $file = $_FILES['photo'];

    if ($file['error'] == 0) {
        $uploadDir = 'assets/images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = time() . '_' . $file['name'];
        $target = $uploadDir . $filename;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $photos = json_decode(file_get_contents('photos.json'), true);
            $photos[] = ['title' => $title, 'description' => $description, 'filename' => $filename];
            file_put_contents('photos.json', json_encode($photos));
            header('Location: index.php');
            exit;
        } else {
            $error = "Failed to upload file.";
        }
    } else {
        $error = "File upload error: " . $file['error'];
    }
}

echo "<h1>Add Photo</h1>";
echo "<form action='upload.php' method='post' enctype='multipart/form-data'>";
echo "<input type='text' name='title' placeholder='Title' required>";
echo "<textarea name='description' placeholder='Description'></textarea>";
echo "<input type='file' name='photo' accept='image/*' required>";
echo "<button type='submit'>Upload</button>";
echo "</form>";
echo "<a href='index.php'>Back to Gallery</a>";

include 'includes/footer.php';
?>

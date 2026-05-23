<?php
include "connection.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // فایل ډیلیټ
    $stmt = $conn->prepare("SELECT file_path FROM letters WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $file = $stmt->get_result()->fetch_assoc();

    if ($file && !empty($file['file_path']) && file_exists($file['file_path'])) {
        unlink($file['file_path']);
    }

    // ریکارډ ډیلیټ
    $stmt = $conn->prepare("DELETE FROM letters WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: add_letter.php");
exit;
?>
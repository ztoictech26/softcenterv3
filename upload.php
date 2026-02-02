<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

if (!isset($_FILES['file'], $_POST['subject_id'])) {
    exit("Invalid request");
}

$subject = intval($_POST['subject_id']);
$file = $_FILES['file'];

$allowed = ['pdf','docx','ppt','pptx','xls','xlsx'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    exit("Invalid file type");
}

$dir = "uploads/subject_$subject/";
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$path = $dir . basename($file['name']);

if (!move_uploaded_file($file['tmp_name'], $path)) {
    exit("Upload failed");
}

$stmt = $conn->prepare(
    "INSERT INTO files (subject_id, filename, filepath) VALUES (?, ?, ?)"
);
$stmt->bind_param("iss", $subject, $file['name'], $path);
$stmt->execute();

header("Location: /softcenter/index.php");
exit;

<?php
include "config/db.php";
include "assets/icons.php";

/* 1. User must be logged in */
if (!isset($_SESSION['role'])) {
    exit("Unauthorized access");
}

/* 2. Validate file ID */
if (!isset($_GET['id'])) {
    exit("Invalid request");
}

$id = intval($_GET['id']);

/* 3. Fetch file info */
$stmt = $conn->prepare("SELECT filename, filepath FROM files WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    exit("File not found");
}

$file = $result->fetch_assoc();
$path = $file['filepath'];

/* 4. Check file exists */
if (!file_exists($path)) {
    exit("File missing on server");
}

/* 5. Force download */
header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($file['filename']) . "\"");
header("Content-Length: " . filesize($path));
header("Cache-Control: must-revalidate");
header("Pragma: public");

flush();
readfile($path);
exit;


<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
     exit ("Access denied");
}

include "config/db.php";

if (!isset($_POST['id'], $_POST['name'], $_POST['description'])) {
    exit("Invalid request");
}

$id   = intval($_POST['id']);
$name = trim($_POST['name']);
$desc = trim($_POST['description']);

$stmt = $conn->prepare(
    "UPDATE subjects SET name = ?, description = ? WHERE id = ?"
);
$stmt->bind_param("ssi", $name, $desc, $id);
$stmt->execute();

header("Location: /softcenter/index.php");
exit;

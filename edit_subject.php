<?php
session_start();
include "config/db.php";


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo ("Access denied");
    exit;
  }

$id = intval($_GET['id']);

$q = $conn->prepare("SELECT name, description FROM subjects WHERE id=?");
$q->bind_param("i",$id);
$q->execute();
$result = $q->get_result();

if ($result->num_rows !== 1) exit("Subject not found");
$subject = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login">

<form method="POST" action="update_subject.php">
<h2 style="display:flex;align-items:center;justify-content:center;gap:10px;"><svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16.862 3.487a2.25 2.25 0 0 1 3.182 3.182L8.25 18.463 3.75 19.5l1.037-4.5L16.862 3.487Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg> Edit Subject</h2>

<input type="hidden" name="id" value="<?= $id ?>">

<label>Subject Name</label>
<input name="name" value="<?= htmlspecialchars($subject['name']) ?>" required>

<label>Description</label>
<textarea name="description" rows="4" required><?= htmlspecialchars($subject['description']) ?></textarea>

<button type="submit"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 20h14a1 1 0 0 0 1-1V8.414a1 1 0 0 0-.293-.707l-3.414-3.414A1 1 0 0 0 15.586 4H6a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1Z" stroke="currentColor" stroke-width="1.8"/><path d="M8 20v-6h8v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 4v5h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> Save</button>
<a href="dashboard.php" class="btn btn-secondary" style="margin-top:10px;display:flex;"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Cancel</a>
</form>

</body>
</html>

<link rel="stylesheet" href="assets/css/style_modern_glass_with_icons.css">

<footer class="site-footer">
  All rights reserved © Tristan Jay Palabrica, 2026
</footer>

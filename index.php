<?php
session_start();

if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'user';
}

include "config/db.php";

$subjects = $conn->query("SELECT * FROM subjects");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
<h2><svg class="icon icon-lg" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19.5V6.75A2.75 2.75 0 0 1 6.75 4H20v16H6.75A2.75 2.75 0 0 0 4 22.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 20H6.75A2.75 2.75 0 0 0 4 22.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> SOFTCENTER</h2>

<?php if ($_SESSION['role'] === 'admin'): ?>
     <a href="logout.php" class="btn btn-secondary"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15.75 9V6.75A2.75 2.75 0 0 0 13 4H6.75A2.75 2.75 0 0 0 4 6.75v10.5A2.75 2.75 0 0 0 6.75 20H13A2.75 2.75 0 0 0 15.75 17.25V15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M10 12h9m0 0-3-3m3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> Logout</a>
<?php endif; ?>

<?php if ($_SESSION['role'] === 'user'): ?>
     <a href="login.php" class="btn btn-secondary"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15.75 9V6.75A2.75 2.75 0 0 0 13 4H6.75A2.75 2.75 0 0 0 4 6.75v10.5A2.75 2.75 0 0 0 6.75 20H13A2.75 2.75 0 0 0 15.75 17.25V15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M10 12h9m0 0-3-3m3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> Log In As Admin</a>
<?php endif; ?>

</header>

<div class="container">
<?php while($s = $subjects->fetch_assoc()): ?>
<div class="subject">
<h3>
<span><?= htmlspecialchars($s['name']) ?></span>

<?php if($_SESSION['role']=="admin"): ?>
<a href="edit_subject.php?id=<?= $s['id'] ?>" class="edit" aria-label="Edit subject"><svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16.862 3.487a2.25 2.25 0 0 1 3.182 3.182L8.25 18.463 3.75 19.5l1.037-4.5L16.862 3.487Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></a>
<?php endif; ?>
</h3>

<p class="desc"><?= nl2br(htmlspecialchars($s['description'])) ?></p>

<?php
$files = $conn->query("SELECT * FROM files WHERE subject_id=".$s['id']);
while($f = $files->fetch_assoc()):
?>
<a class="file" href="download.php?id=<?= $f['id'] ?>">
<svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.75h6l4 4V20.25A1.75 1.75 0 0 1 15.25 22H7.75A1.75 1.75 0 0 1 6 20.25V5.5A1.75 1.75 0 0 1 7.75 3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M13 3.75V8h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> <span><?= htmlspecialchars($f['filename']) ?></span>
</a>
<?php endwhile; ?>

<?php if($_SESSION['role']=="admin"): ?>
<form action="upload.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="subject_id" value="<?= $s['id'] ?>">
<input type="file" name="file" required>
<button type="submit"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Add File</button>
</form>
<?php endif; ?>

</div>
<?php endwhile; ?>
</div>

<footer>
    <em>All rights reserved. © Tristan Jay Palabrica, 2026</em>
</footer>

</body>
</html>

<link rel="stylesheet" href="assets/css/style_modern_glass_with_icons.css">
<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: index.php");
    exit;
}

include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['username'];
    $p = hash('sha256', $_POST['password']);

    $q = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $q->bind_param("ss",$u,$p);
    $q->execute();
    $res = $q->get_result();

    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();

        if ($row['role'] !== 'admin') {
            $error = "Admin access only";
        } else {
            $_SESSION['role'] = 'admin';
            header("Location: index.php");
            exit;
        }

    } else {
        $error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login">

<form method="POST">
<h2 style="display:flex;align-items:center;justify-content:center;gap:10px;"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15.75 8.25V6.75A2.75 2.75 0 0 0 13 4H6.75A2.75 2.75 0 0 0 4 6.75v10.5A2.75 2.75 0 0 0 6.75 20H13A2.75 2.75 0 0 0 15.75 17.25v-1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M10 12h10m0 0-3-3m3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> SOFTCENTER</h2>

<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit"><svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15.75 8.25V6.75A2.75 2.75 0 0 0 13 4H6.75A2.75 2.75 0 0 0 4 6.75v10.5A2.75 2.75 0 0 0 6.75 20H13A2.75 2.75 0 0 0 15.75 17.25v-1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M10 12h10m0 0-3-3m3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> Login</button>

<?php if(isset($error)) echo "<p>$error</p>"; ?>
</form>

<footer>
    <em>All rights reserved. © Tristan Jay Palabrica, 2026</em>
</footer>

</body>
</html>


<link rel="stylesheet" href="assets/css/style_modern_glass_with_icons.css">



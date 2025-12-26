<?php
session_start();

if (!isset($_SESSION["is_login"])) {
    header("location: login.php");
    exit();
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <?php include "layout/header.html" ?>

    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION["username"]) ?>!</h1>
    <p>Ini adalah halaman utama setelah Anda berhasil masuk.</p>
    
    <form action="dashboard.php" method="POST">
        <button type="submit" name="logout">Keluar (Logout)</button>
    </form>

    <?php include "layout/footer.html" ?>
</body>
</html>
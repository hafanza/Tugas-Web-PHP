<?php
include "service/database.php";
session_start();

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
}

$register_message = "";

if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $hash_password = hash('sha256', $password);

    try {
        // Menggunakan Prepared Statement untuk keamanan
        $stmt = $db->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hash_password);

        if ($stmt->execute()) {
            $register_message = "Daftar akun berhasil, silakan login.";
        } else {
            $register_message = "Daftar akun gagal, coba lagi.";
        }
    } catch (mysqli_sql_exception) {
        $register_message = "Username sudah ada, silakan ganti.";
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Web PHP</title>
</head>
<body>
    <?php include "layout/header.html" ?>
    
    <h3>DAFTAR AKUN</h3>
    <i style="color: blue;"><?= $register_message ?></i>
    
    <form action="register.php" method="POST">
        <input type="text" placeholder="username" name="username" required />
        <input type="password" placeholder="password" name="password" required />
        <button type="submit" name="register">Daftar Sekarang</button>
    </form>
    
    <?php include "layout/footer.html" ?>
</body>
</html>
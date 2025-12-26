<?php
include "service/database.php";
session_start();

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
}

$login_message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash_password = hash('sha256', $password);

    // Prepared statement untuk login
    $stmt = $db->prepare("SELECT * FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $hash_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;
        header("location: dashboard.php");
    } else {
        $login_message = "Akun tidak ditemukan atau password salah.";
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Web PHP</title>
</head>
<body>
    <?php include "layout/header.html" ?>
    
    <h3>LOGIN AKUN</h3>
    <i style="color: red;"><?= $login_message ?></i>
    
    <form action="login.php" method="POST">
        <input type="text" placeholder="username" name="username" required />
        <input type="password" placeholder="password" name="password" required />
        <button type="submit" name="login">Masuk</button>
    </form>
    
    <?php include "layout/footer.html" ?>
</body>
</html>
<?php
session_start();
include 'db_config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- SAFE CODE (Prepared Statements) ---
    $stmt = $mysqli->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $user = null;
    if ($result->num_rows == 1) {
        $temp_user = $result->fetch_assoc();
        // Verifikasi password (kita pakai plain text di DB, jadi perbandingan biasa)
        if ($password === $temp_user['password']) {
            $user = $temp_user;
        }
    }
    
    if ($user !== null) {
        // --- SUKSES LOGIN ---
        $_SESSION['loggedin'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // SET KEAMANAN DEFAULT SAAT LOGIN JIKA BELUM ADA
        if (!isset($_SESSION['security_level'])) {
            $_SESSION['security_level'] = 'safe'; 
        }
        
        header("location: index.php");
        exit;
        
    } else {
         $error = "Username atau password salah.";
    }
    $stmt->close();
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Login Aplikasi Praktikum</h2>
        <form action="login.php" method="POST">
            <?php if(!empty($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p style="text-align:center; margin-top:15px;">
            Belum punya akun? <a href="register.php">Register di sini</a>
        </p>
    </div>
</body>
</html>
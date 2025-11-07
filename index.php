<?php

session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$current_level = isset($_SESSION['security_level']) ? $_SESSION['security_level'] : 'safe';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php include 'navbar.php'; ?>
        
        <div class="card">
            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Ini adalah aplikasi web terintegrasi untuk praktikum Keamanan Data dan Informasi.</p>
            
            <div class="card-header" style="margin-top: 30px;">
                <h3>Status Keamanan Saat Ini</h3>
                <h3 style="color: <?php echo ($current_level == 'safe') ? 'var(--success-color)' : 'var(--danger-color)'; ?>;">
                    MODE <?php echo strtoupper(htmlspecialchars($current_level)); ?>
                </h3>
            </div>
            <p>Anda dapat mengubah mode ini di halaman <a href="security.php">Keamanan</a>.</p>
            
            <hr style="margin: 20px 0;">
            
            <h4>Materi yang Diimplementasikan:</h4>
            <ul>
                <li><b>SQL Injection:</b> Coba di halaman <a href="sqli.php">Demonstrasi SQL Injection</a>. (Pastikan mode Vulnerable aktif)</li>
                
                <li><b>Stored XSS:</b> Coba di halaman <a href="profile.php">Profile</a> pada bagian "Update Bio".</li>
                <li><b>File Upload Vulnerability:</b> Coba di halaman <a href="profile.php">Profile</a> pada bagian "Upload Foto Profil".</li>
                <li><b>Broken Access Control (BAC):</b> Coba akses <a href="admin.php">Admin Panel</a>.</li>
            </ul>
        </div>
    </div>
</body>
</html>
<?php
session_start();
include 'db_config.php'; 

// LOGIKA BROKEN ACCESS CONTROL DIMULAI DI SINI
$security_level = isset($_SESSION['security_level']) ? $_SESSION['security_level'] : 'safe';

if ($security_level == 'vulnerable') {
    
    // VULNERABLE CODE 
    // Pengecekan login dasar 
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
         echo "Harap login dulu. (Mode: Vulnerable)";
    }

} else {

    // --- SAFE CODE ---
    // Pengecekan di sisi SERVER apakah pengguna punya 'role' admin dari SESSION.
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        
        header("HTTP/1.1 403 Forbidden"); 
?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Akses Ditolak</title>
            <link rel="stylesheet" href="style.css"> 
            <style>
                .error-card {
                    border-left: 5px solid var(--danger-color); 
                    padding: 25px;
                }
                .error-card h2 {
                    color: var(--danger-color); 
                    margin-top: 0;
                }
                .error-card p {
                    font-size: 1.1em;
                    line-height: 1.6;
                }
                .error-mode {
                    margin-top: 20px;
                    font-size: 0.9em;
                    color: #777;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <?php include 'navbar.php'; ?>
                <div class="card error-card"> 
                    <h2>Akses Ditolak</h2>
                    <p>
                        Maaf, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>, 
                        Anda tidak memiliki hak akses untuk melihat halaman ini.
                    </p>
                    <p>Halaman ini dikhususkan untuk administrator sistem.</p>
                    <br>
                    <a href="index.php" class="button">Kembali ke Dashboard</a>
                    
                    <p class="error-mode">(Mode: Safe)</p>
                </div>
            </div>
        </body>
        </html>
<?php
        exit; 
        
    }
    
    
}

// AKHIR LOGIKA BROKEN ACCESS CONTROL
// Ambil semua data user untuk ditampilkan di panel admin
$users_list = [];
$result = $mysqli->query("SELECT id, username, role, bio FROM users");
while ($row = $result->fetch_assoc()) {
    $users_list[] = $row;
}
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php include 'navbar.php'; ?>
        
        <div class="card">
            <h2 style="color: var(--danger-color);">Panel Admin Rahasia</h2>
            <p>Ini adalah halaman yang hanya boleh diakses oleh admin.</p>
            
            <?php if ($security_level == 'vulnerable' && $_SESSION['role'] != 'admin'): ?>
                <div class="message error" style="background-color: #ffebee; border: 1px solid var(--danger-color); color: #c62828; padding: 15px; border-radius: 5px; margin: 20px 0; font-weight: bold;">
                    <b>BAC VULNERABLE:</b> Anda (<?php echo htmlspecialchars($_SESSION['username']); ?>) 
                    seharusnya tidak bisa melihat halaman ini karena role Anda adalah '<?php echo htmlspecialchars($_SESSION['role']); ?>'.
                </div>
            <?php endif; ?>

            <h3>Daftar Semua Pengguna Sistem</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="background-color: #f0f0f0;">
                    <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Username</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Role</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Bio</th>
                </tr>
                <?php foreach ($users_list as $user): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $user['id']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['username']); ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['role']); ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['bio']); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
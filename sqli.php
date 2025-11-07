<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$security_level = $_SESSION['security_level'];
$user_data = null;
$error = '';
$vulnerable_query = '';

// Cek jika ada request 'id' dari form
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // SQL INJECTION
    if ($security_level == 'vulnerable') {
        
        // --- VULNERABLE CODE ---
        // Input pengguna (ID) langsung digabung ke query.
        $sql = "SELECT id, username, role, bio FROM users WHERE id = '$id'";
        $vulnerable_query = $sql; // Simpan query untuk ditampilkan
        
        $result = $mysqli->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user_data = [];
            while ($row = $result->fetch_assoc()) {
                $user_data[] = $row; // Ambil semua data jika payload 'OR 1=1' digunakan
            }
        } else {
            $error = "User tidak ditemukan. (Mode: Vulnerable)";
        }

    } else {
        
        // --- SAFE CODE (VERSI PERBAIKAN FINAL) ---
        
        // LANGKAH 1: Validasi input secara ketat.
        // Cek apakah $id HANYA berisi angka (integer murni).
        
        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            
            // JIKA BUKAN INTEGER MURNI (misal: "1' OR 1=1")
            // Input ini adalah serangan. Langsung tolak.
            $error = "User tidak ditemukan. (Mode: Safe)";
        
        } else {
            
            // JIKA INI INTEGER MURNI (misal: "1" atau "2")
            // Input ini aman. Lanjutkan dengan Prepared Statements.
            $stmt = $mysqli->prepare("SELECT id, username, role, bio FROM users WHERE id = ?");
            
            // bind sebagai integer ("i") sekarang karena ini integer
            $stmt->bind_param("i", $id); 
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result && $result->num_rows > 0) {
                 $user_data = [];
                while ($row = $result->fetch_assoc()) {
                    $user_data[] = $row;
                }
            } else {
                // Ini akan menangkap jika user input ID normal tapi tidak ada (misal: 99)
                $error = "User tidak ditemukan. (Mode: Safe)";
            }
            $stmt->close();
        }
    }
}
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Test</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php include 'navbar.php'; ?>
        
        <div class="card">
            <h2>Demonstrasi SQL Injection</h2>
            <p>Masukkan ID user untuk melihat profilnya. Database berisi ID 1 (admin) dan 2 (user).</p>

            <form action="sqli.php" method="GET" class="form-container" style="max-width: 100%; margin: 20px 0;">
                <div class="form-group">
                    <label for="id">Masukkan User ID:</label>
                    <input type="text" name="id" id="id" placeholder="Contoh: 1">
                </div>
                <button type="submit" class="btn">Cari User</button>
            </form>

            <?php if (!empty($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($security_level == 'vulnerable' && !empty($vulnerable_query)): ?>
                <div class="message error" style="text-align: left; word-break: break-all;">
                    <b>Query Rentan yang Dieksekusi:</b><br>
                    <code><?php echo htmlspecialchars($vulnerable_query); ?></code>
                </div>
            <?php endif; ?>

            <?php if ($user_data !== null): ?>
                <h3>Hasil Pencarian:</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="background-color: #f0f0f0;">
                        <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Username</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Role</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Bio</th>
                    </tr>
                    <?php foreach ($user_data as $user): ?>
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $user['id']; ?></td>
                        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['username']); ?></td>
                        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['role']); ?></td>
                        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['bio']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
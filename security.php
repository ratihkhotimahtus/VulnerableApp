<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['security_level'])) {
        $level = $_POST['security_level'];
        if ($level == 'safe' || $level == 'vulnerable') {
            $_SESSION['security_level'] = $level;
            $message = "Level keamanan diubah menjadi: " . htmlspecialchars($level);
        }
    }
}

$current_level = isset($_SESSION['security_level']) ? $_SESSION['security_level'] : 'safe';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Keamanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php include 'navbar.php'; ?>
        
        <div class="form-container" style="max-width: 600px;">
            <h2>Pengaturan Level Keamanan</h2>
            <p>Pilih level keamanan untuk aplikasi. Ini akan mengaktifkan (Vulnerable) atau menonaktifkan (Safe) perlindungan.</p>

            <?php if(!empty($message)): ?>
                <div class="message success"><?php echo $message; ?></div>
            <?php endif; ?>

            <form action="security.php" method="POST">
                <div class="form-group">
                    <label for="security_level">Pilih Mode:</label>
                    <select name="security_level" id="security_level" class="form-control">
                        <option value="safe" <?php echo ($current_level == 'safe') ? 'selected' : ''; ?>>
                            Mode Safe (Aman)
                        </option>
                        <option value="vulnerable" <?php echo ($current_level == 'vulnerable') ? 'selected' : ''; ?>>
                            Mode Vulnerable (Rentan)
                        </option>
                    </select>
                </div>
                <button type="submit" class="btn">Simpan Pengaturan</button>
            </form>
        </div>
    </div>
</body>
</html>
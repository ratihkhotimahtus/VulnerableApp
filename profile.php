<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$security_level = $_SESSION['security_level'];
$message_bio = '';
$error_bio = '';
$message_pic = '';
$error_pic = '';

// LOGIKA STORED XSS
if (isset($_POST['update_bio'])) {
    $bio = $_POST['bio'];

    // Saat menyimpan, kita selalu pakai prepared statement agar aman dari SQLi
    $stmt = $mysqli->prepare("UPDATE users SET bio = ? WHERE id = ?");
    $stmt->bind_param("si", $bio, $user_id);
    if ($stmt->execute()) {
        $message_bio = "Bio berhasil diperbarui!";
    } else {
        $error_bio = "Gagal memperbarui bio.";
    }
    $stmt->close();
}

// LOGIKA FILE UPLOAD VULNERABILITY
if (isset($_POST['upload_pic'])) {
    if (isset($_FILES["profile_pic"]) && $_FILES["profile_pic"]["error"] == 0) {
        $target_dir = "uploads/";
        $original_filename = basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $original_filename;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if ($security_level == 'vulnerable') {
            
            // --- VULNERABLE CODE ---
            // Tidak ada validasi tipe file. Langsung pindahkan dengan nama asli.
            // Payload: Upload file 'shell.php'
            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $mysqli->query("UPDATE users SET profile_pic = '$target_file' WHERE id = $user_id");
                $message_pic = "File " . htmlspecialchars($original_filename) . " berhasil di-upload. (Mode: Vulnerable)";
            } else {
                $error_pic = "Error saat upload. (Mode: Vulnerable)";
            }

        } else {
            
            // --- SAFE CODE ---
            // 1. Cek ekstensi (Allow-list)
            $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
            if (!in_array($file_type, $allowed_types)) {
                $error_pic = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan. (Mode: Safe)";
            }
            // 2. Cek ukuran file (misal, maks 1MB)
            else if ($_FILES["profile_pic"]["size"] > 1000000) {
                $error_pic = "File terlalu besar (Maks 1MB). (Mode: Safe)";
            } else {
                // 3. Buat nama file baru yang unik
                $new_filename = uniqid('img_', true) . '.' . $file_type;
                $safe_target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $safe_target_file)) {
                    $mysqli->query("UPDATE users SET profile_pic = '$safe_target_file' WHERE id = $user_id");
                    $message_pic = "File berhasil di-upload dengan aman. (Mode: Safe)";
                } else {
                    $error_pic = "Error saat upload. (Mode: Safe)";
                }
            }
        }
    } else {
        $error_pic = "Tidak ada file yang dipilih atau terjadi error.";
    }
}


// Ambil data user terbaru untuk ditampilkan
$result = $mysqli->query("SELECT username, bio, profile_pic FROM users WHERE id = $user_id");
$user_data = $result->fetch_assoc();
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php include 'navbar.php'; ?>

        <div class="card">
            <div class="card-header">
                <div style="display: flex; align-items: center;">
                    <img src="<?php echo htmlspecialchars($user_data['profile_pic'] ? $user_data['profile_pic'] : 'default-pic.jpg'); ?>" 
                         alt="Foto Profil" class="profile-pic"
                         onerror="this.src='default-pic.jpg';"> <h2>Profil <?php echo htmlspecialchars($user_data['username']); ?></h2>
                </div>
            </div>

            <div class="card" style="margin-top:0;">
                <h3>Bio Anda Saat Ini:</h3>
                <div style="background: #f9f9f9; border: 1px solid #eee; padding: 15px; border-radius: 6px;">
                    <?php
                    
                    // OUTPUT XSS 
                    if ($security_level == 'vulnerable') {
                        // --- VULNERABLE CODE ---
                        // Langsung 'echo' data dari DB.
                        // Payload: <script>alert('XSS Terjadi!');</script>
                        echo $user_data['bio']; 
                    } else {
                        // --- SAFE CODE ---
                        // Gunakan htmlspecialchars() untuk menonaktifkan tag HTML.
                        echo htmlspecialchars($user_data['bio'], ENT_QUOTES, 'UTF-8');
                    }

                    ?>
                </div>
            </div>

            <div class="card" style="margin-top: 20px;">
                <h3>Update Bio (Stored XSS Test)</h3>
                <form action="profile.php" method="POST">
                    <?php if(!empty($message_bio)): ?><div class="message success"><?php echo $message_bio; ?></div><?php endif; ?>
                    <?php if(!empty($error_bio)): ?><div class="message error"><?php echo $error_bio; ?></div><?php endif; ?>
                    <div class="form-group">
                        <label for="bio">Bio Baru:</label>
                        <textarea name="bio" id="bio" rows="4"><?php echo htmlspecialchars($user_data['bio']); ?></textarea>
                    </div>
                    <button type="submit" name="update_bio" class="btn">Simpan Bio</button>
                </form>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h3>Update Foto Profil (File Upload Test)</h3>
                <form action="profile.php" method="POST" enctype="multipart/form-data">
                    <?php if(!empty($message_pic)): ?><div class="message success"><?php echo $message_pic; ?></div><?php endif; ?>
                    <?php if(!empty($error_pic)): ?><div class="message error"><?php echo $error_pic; ?></div><?php endif; ?>
                    <div class="form-group">
                        <label for="profile_pic">Pilih file (jpg, png, atau... php?):</label>
                        <input type="file" name="profile_pic" id="profile_pic">
                    </div>
                    <button type="submit" name="upload_pic" class="btn">Upload Foto</button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>
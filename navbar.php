<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
    <h1>VulnerableApp</h1>
    <ul>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            
            <li><a href="index.php">Dashboard</a></li>
            
            <li><a href="sqli.php">SQL Injection</a></li> 
            
            <li><a href="profile.php">Profile (XSS & Upload)</a></li>
            <li><a href="admin.php">Admin Panel (BAC)</a></li>
            <li><a href="security.php">Keamanan</a></li>
            <li><a href="logout.php" class="btn-danger">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>
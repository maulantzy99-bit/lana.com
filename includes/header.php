<header class="main-header">
    <div class="logo"><a href="index.php">MIKROHUB STUDENT</a></div> 
    <nav class="main-nav">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">Tentang Kami</a></li>
            <li><a href="team.php">Tim Pengembang</a></li>
            <li class="login-btn">
                <?php 
                // Kita perlu memulai session di header jika belum dimulai di halaman pemanggil
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                if (isset($_SESSION['user_id'])): 
                ?>
                    <a href="logout.php" class="btn btn-delete"><i class="fas fa-sign-out-alt"></i> Logout (<?php echo $_SESSION['username']; ?>)</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>
</header>
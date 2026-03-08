<?php
include 'includes/config.php';
session_start();

$login_message = "";

// Jika user sudah login, redirect ke halaman index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username_email = $conn->real_escape_string($_POST['username_email']);
    $password = $_POST['password'];

    // Cari user berdasarkan username atau email
    $sql = "SELECT * FROM users WHERE username = '$username_email' OR email = '$username_email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Verifikasi Password (membandingkan hash)
        if (password_verify($password, $user['password'])) {
            // Login Berhasil
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 
            
            header("Location: umkm_list.php"); // Redirect ke daftar UMKM setelah login
            exit();
        } else {
            $login_message = "<div class='alert error'>Username/Email atau password salah.</div>";
        }
    } else {
        $login_message = "<div class='alert error'>Username/Email atau password salah.</div>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - MikroHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="umkm-main-content">
        <section class="content-section login-register-section">
            <h2>Login Admin MikroHub</h2>
            <?php echo $login_message; ?>
            <form action="login.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username_email">Username atau Email:</label>
                    <input type="text" id="username_email" name="username_email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>
            <p class="mt-20">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
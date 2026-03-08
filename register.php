<?php
// register.php
include 'includes/config.php';
session_start();

$register_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // Password plain text dari form

    // 1. Validasi Input (Sederhana)
    if (empty($username) || empty($email) || empty($password)) {
        $register_message = "<div class='alert error'>Semua kolom wajib diisi.</div>";
    } else {
        // 2. Hash Password (Wajib!)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // 3. Insert ke Database
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            $register_message = "<div class='alert success'>Pendaftaran berhasil! Silakan <a href='login.php'>Login</a>.</div>";
        } else {
            // Cek jika username/email duplikat
            if ($conn->errno == 1062) {
                $register_message = "<div class='alert error'>Username atau Email sudah terdaftar.</div>";
            } else {
                $register_message = "<div class='alert error'>Error saat pendaftaran: " . $conn->error . "</div>";
            }
        }
    }
}
           
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Admin - MikroHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="umkm-main-content">
        <section class="content-section login-register-section">
            <h2>Pendaftaran Akun Admin</h2>
            <?php echo $register_message; ?>
            <form action="register.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Daftar</button>
            </form>
            <p class="mt-20">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
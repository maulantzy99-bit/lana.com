<?php 
// about.php
// Pastikan file footer.php ada di includes/

$about_info = [
    'tujuan' => 'Menjadi jembatan digital utama yang menghubungkan UMKM kreatif mahasiswa Semarang dengan pasar yang lebih luas, memberikan wadah promosi dan pengembangan bisnis yang inklusif.',
    'latar_belakang' => 'Web ini dibuat sebagai tugas kelompok mata kuliah pemrograman websebagai 2025.',
    'dibuat_pada' => 'November-Desember 2025',
    'visi_kedepan' => 'Memperluas jaringan pasar memperbaiki tampilan menjadi mahasiswa super power dan menjadi presiden.'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami - MikroHub Semarang</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="umkm-main-content">
        <section class="content-section about-page-section">
            <div class="about-container">
                <h2 class="centered-title">Tentang MikroHub Student</h2>
                <p class="tagline">"Platform untuk Share Bisnis Mahasiswa Semarang"</p>

                <div class="about-grid">
                    <div class="about-card">
                        <h3><i class="fas fa-bullseye"></i> Tujuan Kami</h3>
                        <p><?php echo $about_info['tujuan']; ?></p>
                    </div>
                    <div class="about-card">
                        <h3><i class="fas fa-lightbulb"></i> Latar Belakang Dibuat</h3>
                        <p><?php echo $about_info['latar_belakang']; ?></p>
                    </div>
                </div>

                <div class="detail-info">
                    <h3>Detail Proyek</h3>
                    <ul>
                        <li><i class="fas fa-calendar-alt"></i> Dibuat Pada: <?php echo $about_info['dibuat_pada']; ?></li>
                        <li><i class="fas fa-rocket"></i> Visi Kedepan: <?php echo $about_info['visi_kedepan']; ?></li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
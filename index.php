<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MikroHub Semarang Student - Platform Digital UMKM Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body>

    <?php include 'includes/header.php'; ?>
      
    <section class="hero-section">
        <div class="hero-content" data-aos="zoom-in"  data-aos-duration="3000"    data-aos-delay="1000">
            <span class="badge-new">Platform Digital UMKM Mahasiswa</span>
            
            <h1>Eksplorasi UMKM kreatif, inovatif, dan inspiratif karya mahasiswa Semarang.</h1>
            
            <p class="tagline">
                Platform digital UMKM mahasiswa Semarang. Temukan, dukung, dan kembangkan bisnis kreatif!
            </p>
            
        <a href="umkm_list.php" 
        class="cta-button">Jelajahi UMKM</a >
        </div>
    </section>

    <section id="about" class="content-section about-section">
        <h2>Apa itu MikroHub? </h2>
        <p>MikroHub Semarang adalah platform yang bertujuan untuk memperkenalkan UMKM kecil milik mahasiswa di Kota Semarang. Website ini membantu pelaku usaha pemula untuk memperluas jangkauan bisnis secara digital.</p >
    </section>

    <section id="kategori" class="content-section categories-section">
        <h2>Kategori UMKM</h2>
        <div class="category-grid">
            <div class="category-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-burger"></i>
                <h3>Makanan & Minuman</h3>
                <p>UMKM kuliner, snack, minuman, dan makanan sehat.</p>
            </div>
            <div class="category-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-tshirt"></i>
                <h3>Fashion & Thrifting</h3>
                <p>Pakaian, thrift, aksesoris, dan produk fashion mahasiswa.</p>
            </div>
            <div class="category-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-tools"></i>
                <h3>Jasa & Layanan</h3>
                <p>Jasa desain, printing, digital, dan layanan mahasiswa.</p>
            </div>
            <div class="category-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-shopping-cart"></i>
                <h3>Retail & Harian</h3>
                <p>Produk kebutuhan harian, retail, dan toko mahasiswa.</p>
            </div>
        </div>
    </section>

    <section class="content-section features-section">
        <h2>Kenapa Memilih MikroHub?</h2>
        <div class="feature-grid">
            <div class="feature-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-globe"></i>
                <h3>Mudah Diakses</h3>
                <p>Seluruh UMKM mahasiswa tersedia dalam satu website.</p>
            </div>
            <div class="feature-item"   data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-bolt"></i>
                <h3>Cepat & Praktis</h3>
                <p>Dapat langsung melihat daftar UMKM dan kontak mereka.</p>
            </div>
            <div class="feature-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-lock"></i>
                <h3>Terpercaya</h3>
                <p>Semua UMKM diverifikasi mahasiswa aktif di Semarang.</p>
            </div>
            <div class="feature-item" data-aos="fade-up" data-aos-duration="2000">
                <i class="fas fa-gift"></i>
                <h3>Gratis</h3>
                <p>Tidak ada biaya untuk pengguna atau UMKM.</p>
            </div>
        </div>
    </section>
<?php $is_hompage = true; ?>
   <?php include 'includes/footer.php'; ?>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    AOS.init();
    </script>
</body>
</html>
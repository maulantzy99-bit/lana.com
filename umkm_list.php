<?php
session_start(); 
include 'includes/config.php'; 
$status_message = "";
if (isset($_SESSION['status_message'])) {
    $status_message = $_SESSION['status_message'];
    unset($_SESSION['status_message']);
}
$sql = "SELECT id, nama, kategori, pemilik, kontak, link_ig, link_shopee, gambar 
        FROM umkm ORDER BY nama ASC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $umkm_list = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $umkm_list = []; 
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar UMKM Mahasiswa - MikroHub Semarang</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>
   
    <main class="umkm-main-content">
    <main class="umkm-main-content">
     <section class="content-section umkm-list-section">
            <div class="list-header">
                <h2>Daftar UMKM Mahasiswa Semarang</h2>
                <?php if (isset($_SESSION['user_id'])): ?>
                  <a href="tambah_umkm.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah UMKM Baru</a>
                <?php endif; ?>
            </div>

            <?php echo $status_message; // Pesan akan muncul di sini ?>
    

            <div class="umkm-card-grid" data-aos="fade-up" data-aos-duration="2000"> <?php 
                if (count($umkm_list) > 0) {
                    foreach ($umkm_list as $umkm) {
                        echo "<div class='umkm-card'>";
                        
                        // GAMBAR PRODUK BARU
                        echo "<div class='umkm-img-container'>";
                        if ($umkm['gambar']) {
                            echo "<img src='" . htmlspecialchars($umkm['gambar']) . "' alt='Gambar Produk'>";
                        } else {
                            // Placeholder jika gambar tidak ada
                            echo "<img src='assets/umkm_images/placeholder.png' alt='No Image'>";
                        }
                        echo "</div>"; // End umkm-img-container

                        // Konten Card
                        echo "<h3>" . htmlspecialchars($umkm['nama']) . "</h3>";
                        echo "<p class='card-category'><i class='fas fa-tag'></i> " . htmlspecialchars($umkm['kategori']) . "</p>";
                        
                        // LINK IG & SHOPEE BARU
                        echo "<div class='umkm-links'>";
                        if (!empty($umkm['link_ig'])) {
                            echo "<a href='" . htmlspecialchars($umkm['link_ig']) . "' target='_blank' class='link-ig'><i class='fab fa-instagram'></i></a>";
                        }
                        if (!empty($umkm['link_shopee'])) {
                            echo "<a href='" . htmlspecialchars($umkm['link_shopee']) . "' target='_blank' class='link-shopee'><i class='fas fa-shopping-bag'></i></a>";
                        }
                        echo "</div>"; // End umkm-links

                        // Detail Kontak
                        echo "<p><i class='fas fa-user'></i> Pemilik: " . htmlspecialchars($umkm['pemilik']) . "</p>";
                        echo "<p><i class='fas fa-phone'></i> Kontak: " . htmlspecialchars($umkm['kontak']) . "</p>";
                        
                        // Tombol Aksi
                        echo "<div class='card-actions'>";
                        echo "<a href='view_umkm.php?id=" . $umkm['id'] . "' class='btn btn-view'><i class='fas fa-eye'></i> Lihat</a>";

                        // Tombol Hapus hanya muncul jika sudah login
                        if (isset($_SESSION['user_id'])) { 
                        echo "<a href='delete_umkm.php?id=" . $umkm['id'] . "' onclick=\"return confirm('Yakin hapus UMKM: " . htmlspecialchars($umkm['nama']) . "?');\" class='btn btn-delete'><i class='fas fa-trash-alt'></i> Hapus</a>";
                        }   
                        echo "</div>"; 

                        echo "</div>";
                    }
                } else {
                    echo "<p class='no-data-msg'>Belum ada data UMKM yang tercatat. Silakan tambah UMKM baru!</p>";
                }
                ?>
            </div>


        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    
</body>
</html>
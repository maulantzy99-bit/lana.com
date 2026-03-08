<?php
include 'includes/config.php';
session_start(); 

$umkm = null;
$status_message = "";
$is_logged_in = isset($_SESSION['user_id']); 
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $umkm_id = $_GET['id'];
    if (isset($_SESSION['status_message'])) {
        $status_message = $_SESSION['status_message'];
        unset($_SESSION['status_message']);
    }
    $sql_umkm = "SELECT * FROM umkm WHERE id = $umkm_id";
    $result_umkm = $conn->query($sql_umkm);

    if ($result_umkm->num_rows > 0) {
        $umkm = $result_umkm->fetch_assoc();
    } else {
        $conn->close();
        header("Location: umkm_list.php");
        exit();
    }
} else {
    header("Location: umkm_list.php");
    exit();
}
$browser_path = "assets/produk_images/"; 
$target_dir = __DIR__ . "/assets/produk_images/"; 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    if (!$is_logged_in) {
        $_SESSION['status_message'] = "<div class='alert error'>Anda harus login untuk menambah produk.</div>";
        header("Location: view_umkm.php?id=$umkm_id");
        exit();
    }
    $nama_produk = $conn->real_escape_string($_POST['nama_produk']);
    $harga = $conn->real_escape_string($_POST['harga']);

    $gambar_produk_path = ""; 
    $uploadOk = 1;
    if (isset($_FILES["gambar_produk"]) && $_FILES["gambar_produk"]["error"] == 0) {
        if (!is_dir($target_dir)) {
            if (!mkdir($target_dir, 0777, true)) {
                $status_message = "<div class='alert error'>Gagal membuat folder upload. Mohon cek izin folder.</div>";
                $uploadOk = 0;
            }
        }
        if ($uploadOk == 1) {
            $file_name = basename($_FILES["gambar_produk"]["name"]);
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $unique_name = time() . "_" . uniqid() . "." . $file_extension;
            $target_file = $target_dir . $unique_name;

            if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
                $status_message = "<div class='alert error'>Maaf, hanya file JPG, JPEG, & PNG yang diizinkan untuk gambar produk.</div>";
                $uploadOk = 0;
            }

            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["gambar_produk"]["tmp_name"], $target_file)) {
                    $gambar_produk_path = $browser_path . $unique_name; 
                } else {
                    $status_message = "<div class='alert error'>Maaf, terjadi kesalahan saat mengunggah gambar produk. (Cek izin folder).</div>";
                    $uploadOk = 0;
                }
            }
        }
    } else {
        $status_message = "<div class='alert error'>Gambar produk wajib diunggah.</div>";
        $uploadOk = 0;
    }
    if ($uploadOk == 1) {
        $sql_insert = "INSERT INTO produk (umkm_id, nama_produk, harga, gambar_produk) 
                       VALUES ($umkm_id, '$nama_produk', $harga, '$gambar_produk_path')";

        if ($conn->query($sql_insert) === TRUE) {
            $_SESSION['status_message'] = "<div class='alert success'>Produk **$nama_produk** berhasil ditambahkan!</div>";
            header("Location: view_umkm.php?id=$umkm_id");
            exit();
        } else {
            $status_message = "<div class='alert error'>Error saat menyimpan produk: " . $conn->error . "</div>";
        }
    }
}
$sql_produk = "SELECT * FROM produk WHERE umkm_id = $umkm_id ORDER BY id DESC";
$result_produk = $conn->query($sql_produk);

$conn->close(); 
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail UMKM: <?php echo htmlspecialchars($umkm['nama']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>
    <section class="page-banner">
    </section>
    <main class="umkm-main-content">
        <section class="content-section umkm-detail-section">
            
            <div class="detail-header">
                <a href="umkm_list.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Daftar UMKM</a>
                <h2>Detail UMKM: <?php echo htmlspecialchars($umkm['nama']); ?></h2>
            </div>
            
            <?php echo $status_message; ?>

            <div class="umkm-summary-card">
                <p><strong>Kategori:</strong> <?php echo htmlspecialchars($umkm['kategori']); ?></p>
                <p><strong>Pemilik:</strong> <?php echo htmlspecialchars($umkm['pemilik']); ?></p>
                <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($umkm['deskripsi']); ?></p>
            </div>
            
            <?php if ($is_logged_in): // ?>
            <div class="add-product-toggle">
                <button id="toggle-form" class="btn btn-view"><i class="fas fa-plus"></i> Tambah Produk Baru</button>
            </div>
            
            <div id="product-form-container" class="form-container" style="display: none;">
                <h3>Tambahkan Produk untuk <?php echo htmlspecialchars($umkm['nama']); ?></h3>
                <form action="view_umkm.php?id=<?php echo $umkm_id; ?>" method="POST" class="umkm-form" enctype="multipart/form-data">
                    <input type="hidden" name="add_product" value="1">

                    <div class="form-group">
                        <label for="nama_produk">Nama Produk:</label>
                        <input type="text" id="nama_produk" name="nama_produk" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="harga">Harga (Rp):</label>
                        <input type="number" id="harga" name="harga" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gambar_produk">Gambar Produk (JPG/PNG):</label>
                        <input type="file" id="gambar_produk" name="gambar_produk" accept="image/jpeg, image/png" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Produk</button>
                </form>
            </div>
            <?php endif; ?>
            
            <h3>Daftar Produk</h3>
            <div class="product-card-grid">
                <?php 
                if ($result_produk->num_rows > 0) {
                    while($produk = $result_produk->fetch_assoc()) {
                        $harga_formatted = number_format($produk['harga'], 0, ',', '.'); 
                        echo "<div class='product-card'>";
                        
                        // Gambar Produk
                        echo "<div class='product-img-container'>";
                        echo "<img src='" . htmlspecialchars($produk['gambar_produk']) . "' alt='" . htmlspecialchars($produk['nama_produk']) . "'>";
                        echo "</div>"; 
                        
                        // Detail
                        echo "<h4>" . htmlspecialchars($produk['nama_produk']) . "</h4>";
                        echo "<p class='product-price'>Rp " . $harga_formatted . "</p>";
                        
                        // Tombol Aksi Produk (Opsional: Edit/Hapus Produk)
                        echo "<div class='product-actions'>";
                        
                        // Tombol Hapus hanya muncul jika user sudah login
                        if ($is_logged_in) {
                            echo "<a href='delete_produk.php?id=" . $produk['id'] . "&umkm_id=" . $umkm_id . "' onclick=\"return confirm('Apakah Anda yakin ingin menghapus produk " . htmlspecialchars($produk['nama_produk']) . "?');\" class='btn btn-delete btn-sm'><i class='fas fa-trash-alt'></i> Hapus</a>";
                        }
                        
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='no-data-msg'>UMKM ini belum memiliki produk yang terdaftar.</p>";
                }
                ?>
            </div>

        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <?php if ($is_logged_in):  ?>
    <script>
    
    document.getElementById('toggle-form').addEventListener('click', function() {
        const formContainer = document.getElementById('product-form-container');
        if (formContainer.style.display === 'none' || formContainer.style.display === '') {
            formContainer.style.display = 'block';
            this.textContent = 'Sembunyikan Form';
            this.classList.remove('btn-view');
            this.classList.add('btn-delete');
        } else {
            formContainer.style.display = 'none';
            this.textContent = 'Tambah Produk Baru';
            this.classList.remove('btn-delete');
            this.classList.add('btn-view');
        }
    });
    </script>
    <?php endif; ?>
</body>
</html>
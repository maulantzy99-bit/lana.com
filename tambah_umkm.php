<?php
// tambah_umkm.php
include 'includes/config.php';

$status_message = "";
$target_dir = "assets/umkm_images/"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil & Sanitasi data dari form
    $nama = $conn->real_escape_string($_POST['nama']);
    $kategori = $conn->real_escape_string($_POST['kategori']);
    $pemilik = $conn->real_escape_string($_POST['pemilik']);
    $kontak = $conn->real_escape_string($_POST['kontak']);
    $link_ig = $conn->real_escape_string($_POST['link_ig']);
    $link_shopee = $conn->real_escape_string($_POST['link_shopee']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);

    $gambar_path = ""; // Default path gambar

    // 2. Proses Upload Gambar
    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] == 0) {
        
        // Pastikan direktori ada
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES["gambar"]["name"]);
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_name = time() . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $unique_name;
        $uploadOk = 1;

        // Cek format file (hanya JPG, JPEG, PNG)
        if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
            $status_message = "<div class='alert error'>Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.</div>";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                $gambar_path = $target_file;
            } else {
                $status_message = "<div class='alert error'>Maaf, terjadi kesalahan saat mengunggah file.</div>";
            }
        }
    }

    // 3. Query untuk memasukkan data ke database
    if ($uploadOk == 1) {
        $sql = "INSERT INTO umkm (nama, kategori, pemilik, kontak, link_ig, link_shopee, deskripsi, gambar) 
                VALUES ('$nama', '$kategori', '$pemilik', '$kontak', '$link_ig', '$link_shopee', '$deskripsi', '$gambar_path')";

        if ($conn->query($sql) === TRUE) {
            $status_message = "<div class='alert success'>UMKM **$nama** berhasil ditambahkan!</div>";
        } else {
            $status_message = "<div class='alert error'>Error: " . $sql . "<br>" . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah UMKM Baru</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="umkm-main-content">
        <section class="content-section form-section">
            <h2>Tambah UMKM Baru</h2>
            
            <?php echo $status_message;  ?>
           

            <form action="tambah_umkm.php" method="POST" class="umkm-form" enctype="multipart/form-data"> 
                
                <div class="form-group"><label for="nama">Nama UMKM:</label><input type="text" id="nama" name="nama" required></div>
                <div class="form-group">
                    <label for="kategori">Kategori:</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Makanan & Minuman">Makanan & Minuman</option>
                        <option value="Fashion & Thrifting">Fashion & Thrifting</option>
                        <option value="Jasa & Layanan">Jasa & Layanan</option>
                        <option value="Retail & Harian">Retail & Harian</option>
                    </select>
                </div>
                <div class="form-group"><label for="pemilik">Nama Pemilik:</label><input type="text" id="pemilik" name="pemilik" required></div>
                <div class="form-group"><label for="kontak">Kontak (WA/Telp):</label><input type="text" id="kontak" name="kontak" required></div>

                <div class="form-group"><label for="link_ig">Link Instagram (Opsional):</label><input type="text" id="link_ig" name="link_ig" placeholder="Contoh: https://instagram.com/umkm_nama"></div>
                <div class="form-group"><label for="link_shopee">Link Shopee (Opsional):</label><input type="text" id="link_shopee" name="link_shopee" placeholder="Contoh: https://shopee.co.id/umkm_nama"></div>
                
                <div class="form-group">
                    <label for="gambar">Unggah Gambar Produk (Max 1MB):</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*" required>
                </div>
                
                <div class="form-group"><label for="deskripsi">Deskripsi Singkat:</label><textarea id="deskripsi" name="deskripsi" rows="4"></textarea></div>
                
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan UMKM</button>
                <a href="umkm_list.php" class="btn btn-view"><i class="fas fa-list"></i> Kembali ke Daftar</a>
            </form>


        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
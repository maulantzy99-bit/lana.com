<?php
include 'includes/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['status_message'] = "<div class='alert error'>Anda harus login untuk melakukan aksi ini.</div>";
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id']) && isset($_GET['umkm_id']) && is_numeric($_GET['umkm_id'])) {
    
    $produk_id = $_GET['id'];
    $umkm_id = $_GET['umkm_id']; 
    $sql_select = "SELECT gambar_produk FROM produk WHERE id = $produk_id";
    $result = $conn->query($sql_select);
    $produk = $result->fetch_assoc();
    $gambar_path = $produk['gambar_produk'];
    $root_path = __DIR__ . "/"; 
    $absolute_file_path = $root_path . $gambar_path;
    $sql_delete = "DELETE FROM produk WHERE id = $produk_id";
    if ($conn->query($sql_delete) === TRUE) {
        if (!empty($gambar_path) && file_exists($absolute_file_path)) {
            unlink($absolute_file_path);
        }
        $_SESSION['status_message'] = "<div class='alert success'>Produk berhasil dihapus!</div>";

    } else {
        $_SESSION['status_message'] = "<div class='alert error'>Error saat menghapus produk: " . $conn->error . "</div>";
    }
    $conn->close();
    header("Location: view_umkm.php?id=$umkm_id");
    exit();
} else {
    $_SESSION['status_message'] = "<div class='alert error'>ID produk atau ID UMKM tidak valid.</div>";
    header("Location: umkm_list.php");
    exit();
}
?>
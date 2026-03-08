<?php
include 'includes/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {

    $_SESSION['status_message'] = "<div class='alert error'>Anda harus login untuk melakukan aksi ini.</div>";
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_umkm = $_GET['id'];
    $sql_select = "SELECT gambar FROM umkm WHERE id = $id_umkm";
    $result = $conn->query($sql_select);

    if ($result->num_rows > 0) {
        $umkm = $result->fetch_assoc();
        $gambar_path = $umkm['gambar'];
        $sql_delete = "DELETE FROM umkm WHERE id = $id_umkm";

        if ($conn->query($sql_delete) === TRUE) {
            if (!empty($gambar_path) && file_exists($gambar_path)) {
                unlink($gambar_path);
            }
            session_start();
            $_SESSION['status_message'] = "<div class='alert success'>UMKM berhasil dihapus!</div>";

        } else {
            session_start();
            $_SESSION['status_message'] = "<div class='alert error'>Error saat menghapus data: " . $conn->error . "</div>";
        }
    } else {
        session_start();
        $_SESSION['status_message'] = "<div class='alert error'>UMKM dengan ID tersebut tidak ditemukan.</div>";
    }
    $conn->close();
    header("Location: umkm_list.php");
    exit();

} else {
    header("Location: umkm_list.php");
    exit();
}
?>
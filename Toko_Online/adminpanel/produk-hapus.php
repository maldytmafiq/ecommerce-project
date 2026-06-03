<?php
require "session.php";
require "../JS/koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    // get image name to delete file
    $r = mysqli_query($con, "SELECT gambar FROM produk WHERE id = $id");
    $row = mysqli_fetch_assoc($r);
    $gambar = $row['gambar'] ?? '';

    $res = mysqli_query($con, "DELETE FROM produk WHERE id = $id");
    if ($res) {
        if ($gambar && file_exists(__DIR__ . '/../image/produk/' . $gambar)) {
            @unlink(__DIR__ . '/../image/produk/' . $gambar);
        }
        header('Location: produk.php?msg=deleted');
        exit;
    } else {
        $err = mysqli_error($con);
        header('Location: produk.php?error=' . urlencode($err));
        exit;
    }
}

header('Location: produk.php');
exit;

<?php
require "session.php";
require "../JS/koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // hapus produk terkait terlebih dahulu karena constraint FK
    mysqli_query($con, "DELETE FROM produk WHERE kategori_id = $id");
    $res = mysqli_query($con, "DELETE FROM kategori WHERE id = $id");

    if ($res) {
        header('Location: kategori.php?msg=deleted');
        exit;
    } else {
        $err = mysqli_error($con);
        header('Location: kategori.php?error=' . urlencode($err));
        exit;
    }
}

header('Location: kategori.php');
exit;

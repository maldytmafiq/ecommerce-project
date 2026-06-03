<?php
require "session.php";
require "../JS/koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';

if ($id <= 0) {
    header('Location: kategori.php');
    exit;
}

$result = mysqli_query($con, "SELECT * FROM kategori WHERE id = $id");
$kategori = mysqli_fetch_assoc($result);

if (!$kategori) {
    header('Location: kategori.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($namaKategori === '' || $slug === '') {
        $error = 'Nama kategori dan slug harus diisi.';
    } else {
        $namaKategori = mysqli_real_escape_string($con, $namaKategori);
        $slug = mysqli_real_escape_string($con, $slug);
        $deskripsi = mysqli_real_escape_string($con, $deskripsi);

        $update = mysqli_query($con, "UPDATE kategori SET nama_kategori = '$namaKategori', slug = '$slug', deskripsi = '$deskripsi' WHERE id = $id");

        if ($update) {
            header('Location: kategori.php?msg=updated');
            exit;
        } else {
            $error = 'Terjadi kesalahan saat memperbarui data kategori: ' . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5e6e0 0%, #f0e6f6 100%);
            min-height: 100vh;
            color: #2a2a2a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container-main {
            margin-top: 40px;
            margin-bottom: 40px;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            background: #ffffff;
        }
        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #c084fc);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #6d28d9, #a855f7);
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container container-main">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3><i class="fas fa-edit"></i> Edit Kategori</h3>
                <p class="mb-0 text-muted">Perbarui data kategori produk.</p>
            </div>
            <a href="kategori.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="kategori-edit.php?id=<?= $id; ?>">
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($_POST['nama_kategori'] ?? $kategori['nama_kategori']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($_POST['slug'] ?? $kategori['slug']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($_POST['deskripsi'] ?? $kategori['deskripsi']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

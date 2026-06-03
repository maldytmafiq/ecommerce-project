<?php
require "session.php";
require "../JS/koneksi.php";

// detect product name column (nama or nama_produk or title)
$colsRes = mysqli_query($con, "SHOW COLUMNS FROM produk");
$cols = array();
while($rcol = mysqli_fetch_assoc($colsRes)) $cols[] = $rcol['Field'];
$nameField = in_array('nama', $cols) ? 'nama' : (in_array('nama_produk', $cols) ? 'nama_produk' : (in_array('title', $cols) ? 'title' : $cols[0]));

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $harga = (float)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '' || $kategori_id <= 0) {
        $error = 'Nama produk dan kategori harus diisi.';
    } else {
        // Handle file upload
        $gambarName = '';
        if (!empty($_FILES['gambar']['name'])) {
            $uploadDir = __DIR__ . '/../image/produk/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            // only allow JPG/JPEG
            $allowed = ['jpg','jpeg'];
            if (!in_array(strtolower($ext), $allowed)) {
                $error = 'Gambar harus berformat JPG.';
            } else {
                // verify MIME type
                $tmpPath = $_FILES['gambar']['tmp_name'];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmpPath);
                finfo_close($finfo);
                if ($mime !== 'image/jpeg' && $mime !== 'image/pjpeg') {
                    $error = 'Gambar harus berformat JPG (MIME mismatch).';
                } else {
                    $gambarName = uniqid('prd_') . '.' . $ext;
                    $target = $uploadDir . $gambarName;
                    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
                        $error = 'Gagal mengunggah gambar.';
                    }
                }
            }
        }

        if ($error === '') {
            $namaEsc = mysqli_real_escape_string($con, $nama);
            $deskripsiEsc = mysqli_real_escape_string($con, $deskripsi);

            $sql = "INSERT INTO produk ({$nameField}, kategori_id, harga, stok, deskripsi, gambar) VALUES ('{$namaEsc}', {$kategori_id}, {$harga}, {$stok}, '{$deskripsiEsc}', '{$gambarName}')";
            $res = mysqli_query($con, $sql);
            if ($res) {
                header('Location: produk.php?msg=added');
                exit;
            } else {
                $error = 'Terjadi kesalahan saat menyimpan produk: ' . mysqli_error($con);
            }
        }
    }
}

// fetch categories for select
$cats = mysqli_query($con, "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS/style.css" />
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-plus"></i> Tambah Produk</h3>
            <a href="produk.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="produk-tambah.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while($c = mysqli_fetch_assoc($cats)): ?>
                        <option value="<?= $c['id'] ?>" <?= (isset($_POST['kategori_id']) && $_POST['kategori_id']==$c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nama_kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" step="0.01" name="harga" class="form-control" value="<?= htmlspecialchars($_POST['harga'] ?? '0') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= htmlspecialchars($_POST['stok'] ?? '0') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar (JPG)</label>
                <input type="file" name="gambar" accept="image/jpeg" class="form-control">
            </div>

            <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
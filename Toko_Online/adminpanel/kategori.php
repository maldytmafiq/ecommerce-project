<?php
require "session.php";
require "../JS/koneksi.php";

$queryKategori = mysqli_query($con, "SELECT * FROM kategori");
$jumlahKategori = mysqli_num_rows($queryKategori);
$msg = $_GET['msg'] ?? '';
$errorMsg = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk</title>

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

        .card h3 {
            color: #5b21b6;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #c084fc);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6d28d9, #a855f7);
        }

        .table thead th {
            background: #ede9fe;
            color: #4f46e5;
            border-bottom: none;
        }

        .table tbody tr {
            background: #ffffff;
        }

        .table tbody tr:hover {
            background: #f8f0ff;
        }

        .alert-warning {
            background: #f8f0ff;
            border-color: #ddd6fe;
            color: #5b21b6;
        }

        .icon-title {
            color: #7c3aed;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container container-main">

    <div class="card p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>
                <i class="fas fa-list"></i>
                Data Kategori
            </h3>

            <a href="kategori-tambah.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Kategori
            </a>
        </div>

        <?php if ($msg === 'added') : ?>
            <div class="alert alert-success">Kategori berhasil ditambahkan.</div>
        <?php elseif ($msg === 'updated') : ?>
            <div class="alert alert-success">Kategori berhasil diperbarui.</div>
        <?php elseif ($msg === 'deleted') : ?>
            <div class="alert alert-success">Kategori berhasil dihapus.</div>
        <?php endif; ?>

        <?php if ($errorMsg) : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <?php if($jumlahKategori == 0){ ?>
            <div class="alert alert-warning">
                Belum ada data kategori.
            </div>
        <?php } else { ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $nomor = 1;
                    while($data = mysqli_fetch_assoc($queryKategori)){
                    ?>

                        <tr>
                            <td><?= $nomor++; ?></td>
                            <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
                            <td><?= htmlspecialchars($data['slug']); ?></td>
                            <td><?= htmlspecialchars($data['deskripsi']); ?></td>
                            <td>
                                <a href="kategori-edit.php?id=<?= $data['id']; ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>

                                <a href="kategori-hapus.php?id=<?= $data['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus kategori ini? Semua produk terkait juga akan dihapus.');">

                                    <i class="fas fa-trash"></i>
                                    Hapus
                                </a>
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
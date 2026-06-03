<?php
require "session.php";
require "../JS/koneksi.php";

// detect product name column
$colsRes = mysqli_query($con, "SHOW COLUMNS FROM produk");
$cols = array();
while($rcol = mysqli_fetch_assoc($colsRes)) $cols[] = $rcol['Field'];
$nameField = in_array('nama', $cols) ? 'nama' : (in_array('nama_produk', $cols) ? 'nama_produk' : (in_array('title', $cols) ? 'title' : $cols[0]));

$q = trim($_GET['q'] ?? '');

$where = '';
if ($q !== '') {
    // split into terms for flexible search
    $terms = preg_split('/\s+/', $q);
    $parts = [];
    foreach ($terms as $t) {
        $t = trim($t);
        if ($t === '') continue;
        $tEsc = mysqli_real_escape_string($con, $t);
        $parts[] = "(p.{$nameField} LIKE '%{$tEsc}%' OR p.deskripsi LIKE '%{$tEsc}%' OR k.nama_kategori LIKE '%{$tEsc}%')";
    }
    if (count($parts) > 0) {
        // require all terms to match (AND) for better relevance
        $where = 'WHERE ' . implode(' AND ', $parts);
    }
}

$sql = "SELECT p.*, k.nama_kategori AS nama_kategori
    FROM produk p
    LEFT JOIN kategori k ON p.kategori_id = k.id
    {$where}";

$queryProduk = mysqli_query($con, $sql);

$jumlahProduk = mysqli_num_rows($queryProduk);
$msg = $_GET['msg'] ?? '';
$errorMsg = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5e6e0 0%, #f0e6f6 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(168, 85, 247, 0.2);
        }

        .container-main{
            margin-top:30px;
            margin-bottom:40px;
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

        .product-image{
            width:70px;
            height:70px;
            object-fit:cover;
            border-radius:10px;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container container-main">

    <div class="card p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>
                <i class="fas fa-box"></i>
                Data Produk
            </h3>

            <a href="produk-tambah.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Produk
            </a>
        </div>

        <?php if ($msg === 'added') : ?>
            <div class="alert alert-success">Produk berhasil ditambahkan.</div>
        <?php elseif ($msg === 'updated') : ?>
            <div class="alert alert-success">Produk berhasil diperbarui.</div>
        <?php elseif ($msg === 'deleted') : ?>
            <div class="alert alert-success">Produk berhasil dihapus.</div>
        <?php endif; ?>

        <?php if ($errorMsg) : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <?php if($jumlahProduk == 0){ ?>

            <div class="alert alert-warning">
                Belum ada produk.
            </div>

        <?php } else { ?>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $nomor = 1;

                    while($data = mysqli_fetch_assoc($queryProduk)){
                    ?>

                        <tr>

                            <td><?= $nomor++; ?></td>

                            <td>
                                <?php
                                $img = $data['gambar'] ?? '';
                                $imgPath = $img && file_exists(__DIR__ . '/../image/produk/' . $img) ? '../image/produk/' . $img : 'https://via.placeholder.com/70x70/ede9fe/6d28d9?text=No+Image';
                                ?>
                                <img src="<?= $imgPath ?>" class="product-image" alt="">
                            </td>

                            <td><?= htmlspecialchars($data[$nameField] ?? 'Produk'); ?></td>

                            <td><?= $data['nama_kategori']; ?></td>

                            <td>
                                Rp <?= number_format($data['harga'],0,',','.'); ?>
                            </td>

                            <td><?= $data['stok']; ?></td>

                            <td>

                                <a href="produk-edit.php?id=<?= $data['id']; ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>

                                <a href="produk-hapus.php?id=<?= $data['id']; ?>"
                                   class="btn btn-danger btn-sm">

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
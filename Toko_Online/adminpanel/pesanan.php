<?php
require "session.php";
require "../JS/koneksi.php";

// try to detect orders table name
$tablesRes = mysqli_query($con, "SHOW TABLES");
$tables = [];
while($t = mysqli_fetch_row($tablesRes)) $tables[] = $t[0];

$candidates = ['pesanan','orders','order','transaksi','pemesanan','orders_tbl'];
$ordersTable = null;
foreach ($candidates as $c) {
    if (in_array($c, $tables)) { $ordersTable = $c; break; }
}

// fallback: try to find table with 'pesan' or 'order' in name
if (!$ordersTable) {
    foreach ($tables as $t) {
        if (stripos($t, 'pesan') !== false || stripos($t, 'order') !== false || stripos($t, 'trans') !== false) {
            $ordersTable = $t; break;
        }
    }
}

$orders = [];
$hasOrders = false;
$errorMsg = '';
if ($ordersTable) {
    // attempt common column names
    $sql = "SELECT * FROM {$ordersTable} ORDER BY id DESC LIMIT 200";
    $res = @mysqli_query($con, $sql);
    if ($res) {
        while($r = mysqli_fetch_assoc($res)) $orders[] = $r;
        $hasOrders = count($orders) > 0;
    } else {
        $errorMsg = mysqli_error($con);
    }
} else {
    $errorMsg = 'Tidak ditemukan tabel pesanan di database.';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS/style.css" />
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background: linear-gradient(135deg,#f5e6e0 0%,#f0e6f6 100%); min-height:100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border:none; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.1); background:#fff; }
        .card h3 { color:#5b21b6; }
        .container-main { margin-top:30px; margin-bottom:40px; }
        .table thead th { background:#ede9fe; color:#4f46e5; border-bottom:none; }
        .table tbody tr:hover { background:#f8f0ff; }
        .btn-primary { background: linear-gradient(135deg,#7c3aed,#c084fc); border:none; }
        .btn-primary:hover { background: linear-gradient(135deg,#6d28d9,#a855f7); }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container container-main">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-shopping-cart"></i> Daftar Pesanan</h3>
            <a href="index.php" class="btn btn-primary"><i class="fas fa-home me-1"></i> Dashboard</a>
        </div>

        <?php if ($errorMsg): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($errorMsg) ?></div>
        <?php endif; ?>

        <?php if (!$ordersTable): ?>
            <div class="alert alert-danger">Tabel pesanan tidak ditemukan. Nama tabel yang tersedia: <?= htmlspecialchars(implode(', ', $tables)) ?></div>
        <?php else: ?>

            <?php if (!$hasOrders): ?>
                <div class="alert alert-info">Belum ada data pesanan.</div>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach($orders as $o): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($o['kode'] ?? $o['order_code'] ?? $o['invoice'] ?? ($o['id'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($o['nama_pelanggan'] ?? $o['customer_name'] ?? $o['customer'] ?? $o['user_id'] ?? '-') ?></td>
                                <td><?= isset($o['total']) ? 'Rp ' . number_format($o['total'],0,',','.') : '-' ?></td>
                                <td><?= htmlspecialchars($o['status'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($o['created_at'] ?? $o['tanggal'] ?? $o['date'] ?? '-') ?></td>
                                <td>
                                    <a href="pesanan-detail.php?id=<?= urlencode($o['id'] ?? '') ?>" class="btn btn-sm btn-warning"><i class="fas fa-eye"></i> Lihat</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
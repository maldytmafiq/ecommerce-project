<?php
require "session.php";
require "../JS/koneksi.php";

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    header('Location: pesanan.php');
    exit;
}

// detect orders table (same logic as pesanan.php)
$tablesRes = mysqli_query($con, "SHOW TABLES");
$tables = [];
while($t = mysqli_fetch_row($tablesRes)) $tables[] = $t[0];
$candidates = ['pesanan','orders','order','transaksi','pemesanan','orders_tbl'];
$ordersTable = null;
foreach ($candidates as $c) { if (in_array($c,$tables)) { $ordersTable = $c; break; } }
if (!$ordersTable) {
    foreach ($tables as $t) {
        if (stripos($t,'pesan')!==false || stripos($t,'order')!==false || stripos($t,'trans')!==false) { $ordersTable = $t; break; }
    }
}

$order = null;
if ($ordersTable) {
    $idEsc = mysqli_real_escape_string($con, $id);
    $res = mysqli_query($con, "SELECT * FROM {$ordersTable} WHERE id = '{$idEsc}' LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $order = mysqli_fetch_assoc($res);
    }
}

if (!$order) {
    $msg = 'Pesanan tidak ditemukan.';
}

// try to detect items/detail table
$itemTable = null;
$itemCandidates = ['order_items','pesanan_detail','pesanan_items','order_detail','order_details','detail_pesanan','pemesanan_detail','transaksi_detail'];
foreach ($itemCandidates as $c) { if (in_array($c,$tables)) { $itemTable = $c; break; } }

// fallback: find any table with column like order_id or pesanan_id
if (!$itemTable) {
    foreach ($tables as $t) {
        $colsRes = mysqli_query($con, "SHOW COLUMNS FROM {$t}");
        $cols = [];
        while($c = mysqli_fetch_assoc($colsRes)) $cols[] = $c['Field'];
        foreach (['order_id','pesanan_id','id_pesanan','id_order','invoice_id','transaksi_id','orderid'] as $colName) {
            if (in_array($colName,$cols)) { $itemTable = $t; break 2; }
        }
    }
}

$items = [];
if ($itemTable && $order) {
    // determine matching column in item table
    $colsRes = mysqli_query($con, "SHOW COLUMNS FROM {$itemTable}");
    $cols = [];
    while($c = mysqli_fetch_assoc($colsRes)) $cols[] = $c['Field'];
    $matchCol = null;
    foreach (['order_id','pesanan_id','id_pesanan','id_order','invoice_id','transaksi_id','orderid'] as $colName) {
        if (in_array($colName,$cols)) { $matchCol = $colName; break; }
    }
    if ($matchCol) {
        $orderIdVal = mysqli_real_escape_string($con, $order['id']);
        $q = "SELECT * FROM {$itemTable} WHERE {$matchCol} = '{$orderIdVal}'";
        $r = @mysqli_query($con, $q);
        if ($r) while($row = mysqli_fetch_assoc($r)) $items[] = $row;
    }
}

// attempt to resolve customer name if stored as user_id
$customerName = null;
if ($order) {
    // common customer columns
    $customerCol = null;
    foreach (['nama_pelanggan','customer_name','customer','user_id','user','buyer_id'] as $c) {
        if (isset($order[$c])) { $customerCol = $c; break; }
    }
    if ($customerCol) {
        $val = $order[$customerCol];
        // if numeric, lookup users table
        if (is_numeric($val)) {
            $uid = (int)$val;
            $ru = mysqli_query($con, "SELECT nama FROM users WHERE id = {$uid} LIMIT 1");
            if ($ru && mysqli_num_rows($ru)>0) {
                $u = mysqli_fetch_assoc($ru);
                $customerName = $u['nama'];
            } else {
                $customerName = $val;
            }
        } else {
            $customerName = $val;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS/style.css" />
</head>
<body>
<?php require "navbar.php"; ?>
<div class="container mt-4">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-receipt"></i> Detail Pesanan</h3>
            <div>
                <a href="pesanan.php" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                <a href="index.php" class="btn btn-primary"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </div>

        <?php if (isset($msg)): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($msg) ?></div>
        <?php else: ?>

            <h5>Informasi Pesanan</h5>
            <table class="table table-sm">
                <tr><th>Kode</th><td><?= htmlspecialchars($order['kode'] ?? $order['order_code'] ?? $order['invoice'] ?? $order['id']) ?></td></tr>
                <tr><th>Pelanggan</th><td><?= htmlspecialchars($customerName ?? ($order['nama_pelanggan'] ?? $order['customer_name'] ?? $order['customer'] ?? '-')) ?></td></tr>
                <tr><th>Total</th><td><?= isset($order['total']) ? 'Rp '.number_format($order['total'],0,',','.') : '-' ?></td></tr>
                <tr><th>Status</th><td><?= htmlspecialchars($order['status'] ?? '-') ?></td></tr>
                <tr><th>Tanggal</th><td><?= htmlspecialchars($order['created_at'] ?? $order['tanggal'] ?? $order['date'] ?? '-') ?></td></tr>
            </table>

            <h5>Item Pesanan</h5>
            <?php if (empty($items)): ?>
                <div class="alert alert-info">Tidak ada detail item yang bisa ditampilkan untuk pesanan ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i=1; foreach($items as $it): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= htmlspecialchars($it['nama_produk'] ?? $it['product_name'] ?? $it['product'] ?? $it['name'] ?? $it['title'] ?? '-') ?></td>
                                <td><?= isset($it['harga']) ? 'Rp '.number_format($it['harga'],0,',','.') : (isset($it['price']) ? 'Rp '.number_format($it['price'],0,',','.') : '-') ?></td>
                                <td><?= htmlspecialchars($it['qty'] ?? $it['quantity'] ?? $it['jumlah'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $sub = null;
                                    if (isset($it['subtotal'])) $sub = $it['subtotal'];
                                    elseif (isset($it['sub_total'])) $sub = $it['sub_total'];
                                    elseif (isset($it['harga']) && isset($it['qty'])) $sub = $it['harga'] * $it['qty'];
                                    elseif (isset($it['price']) && isset($it['quantity'])) $sub = $it['price'] * $it['quantity'];
                                    echo $sub !== null ? 'Rp '.number_format($sub,0,',','.') : '-';
                                    ?>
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
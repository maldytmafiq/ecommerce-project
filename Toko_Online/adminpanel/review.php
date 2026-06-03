<?php
require "session.php";
require "../JS/koneksi.php";

// Detect or find reviews table
$tablesRes = mysqli_query($con, "SHOW TABLES");
$tables = [];
while($t = mysqli_fetch_row($tablesRes)) $tables[] = $t[0];

$candidates = ['review', 'reviews', 'ulasan', 'rating'];
$reviewTable = null;
foreach ($candidates as $c) {
    if (in_array($c, $tables)) { $reviewTable = $c; break; }
}

// Fallback: try to find table with 'review' or 'ulasan' in name
if (!$reviewTable) {
    foreach ($tables as $t) {
        if (stripos($t, 'review') !== false || stripos($t, 'ulasan') !== false || stripos($t, 'rating') !== false) {
            $reviewTable = $t; break;
        }
    }
}

$reviewList = [];
$hasReview = false;
$errorMsg = '';
if ($reviewTable) {
    $sql = "SELECT * FROM {$reviewTable} ORDER BY id DESC LIMIT 200";
    $res = @mysqli_query($con, $sql);
    if ($res) {
        while($r = mysqli_fetch_assoc($res)) $reviewList[] = $r;
        $hasReview = count($reviewList) > 0;
    } else {
        $errorMsg = mysqli_error($con);
    }
} else {
    $errorMsg = 'Tidak ditemukan tabel review di database.';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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

        .table {
            border-collapse: collapse;
        }

        .table thead th {
            background: linear-gradient(135deg, #7c3aed, #c084fc);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        .table tbody tr:hover {
            background: #f9f5ff;
        }

        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.875rem;
        }

        .star-rating {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <?php require "navbar.php"; ?>

    <div class="container-main">
        <div class="container">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="mb-4">
                        <i class="fas fa-star me-2"></i>
                        Review Produk
                    </h3>

                    <?php if ($errorMsg): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($errorMsg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($hasReview): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Produk</th>
                                        <th>Pelanggan</th>
                                        <th>Rating</th>
                                        <th>Komentar</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reviewList as $r): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($r['id'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($r['produk'] ?? $r['produk_id'] ?? $r['product_name'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($r['pelanggan'] ?? $r['customer'] ?? $r['nama'] ?? '-') ?></td>
                                            <td>
                                                <span class="star-rating">
                                                    <?php
                                                        $rating = $r['rating'] ?? $r['bintang'] ?? 0;
                                                        for ($i = 0; $i < $rating; $i++) echo '★';
                                                        for ($i = $rating; $i < 5; $i++) echo '☆';
                                                    ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars(substr($r['komentar'] ?? $r['comment'] ?? '-', 0, 50)) . '...' ?></td>
                                            <td><?= htmlspecialchars($r['tanggal'] ?? $r['created_at'] ?? '-') ?></td>
                                            <td>
                                                <a href="review-detail.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Tidak ada data review.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

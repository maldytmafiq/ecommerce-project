<?php
require "session.php";
require "../JS/koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$errorMsg = '';
$review = null;

// Detect review table
$tablesRes = mysqli_query($con, "SHOW TABLES");
$tables = [];
while($t = mysqli_fetch_row($tablesRes)) $tables[] = $t[0];

$candidates = ['review', 'reviews', 'ulasan', 'rating'];
$reviewTable = null;
foreach ($candidates as $c) {
    if (in_array($c, $tables)) { $reviewTable = $c; break; }
}

if (!$reviewTable) {
    foreach ($tables as $t) {
        if (stripos($t, 'review') !== false || stripos($t, 'ulasan') !== false || stripos($t, 'rating') !== false) {
            $reviewTable = $t; break;
        }
    }
}

if ($reviewTable && $id > 0) {
    $sql = "SELECT * FROM {$reviewTable} WHERE id = {$id}";
    $res = @mysqli_query($con, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $review = mysqli_fetch_assoc($res);
    } else {
        $errorMsg = 'Data review tidak ditemukan.';
    }
} else {
    $errorMsg = 'ID review tidak valid atau tabel tidak ditemukan.';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Review - Admin</title>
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

        .detail-group {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-group:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #5b21b6;
            margin-bottom: 0.5rem;
            display: block;
        }

        .detail-value {
            color: #2a2a2a;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #c084fc);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6d28d9, #a855f7);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #2a2a2a;
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-secondary:hover {
            background: #d1d5db;
            color: #2a2a2a;
        }

        .breadcrumb {
            background: transparent;
        }

        .breadcrumb-item.active {
            color: #5b21b6;
            font-weight: 600;
        }

        .info-icon {
            color: #7c3aed;
            margin-right: 0.5rem;
        }

        .star-rating {
            color: #ffc107;
            font-size: 1.5rem;
        }

        .comment-box {
            background: #f9f5ff;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #7c3aed;
        }
    </style>
</head>
<body>
    <?php require "navbar.php"; ?>

    <div class="container-main">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="review.php">Review Produk</a></li>
                    <li class="breadcrumb-item active">Detail Review</li>
                </ol>
            </nav>

            <?php if ($errorMsg): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($errorMsg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <div class="mt-3">
                    <a href="review.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali
                    </a>
                </div>
            <?php elseif ($review): ?>
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="mb-4">
                            <i class="fas fa-star me-2"></i>
                            Detail Review
                        </h3>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-hashtag info-icon"></i>
                                        ID Review
                                    </span>
                                    <span class="detail-value"><?= htmlspecialchars($review['id'] ?? '-') ?></span>
                                </div>

                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-box info-icon"></i>
                                        Produk
                                    </span>
                                    <span class="detail-value"><?= htmlspecialchars($review['produk'] ?? $review['produk_id'] ?? $review['product_name'] ?? '-') ?></span>
                                </div>

                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-user info-icon"></i>
                                        Pelanggan
                                    </span>
                                    <span class="detail-value"><?= htmlspecialchars($review['pelanggan'] ?? $review['customer'] ?? $review['nama'] ?? '-') ?></span>
                                </div>

                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-star info-icon"></i>
                                        Rating
                                    </span>
                                    <span class="star-rating">
                                        <?php
                                            $rating = $review['rating'] ?? $review['bintang'] ?? 0;
                                            for ($i = 0; $i < $rating; $i++) echo '★';
                                            for ($i = $rating; $i < 5; $i++) echo '☆';
                                        ?>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-envelope info-icon"></i>
                                        Email Pelanggan
                                    </span>
                                    <span class="detail-value"><?= htmlspecialchars($review['email'] ?? '-') ?></span>
                                </div>

                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-calendar info-icon"></i>
                                        Tanggal Review
                                    </span>
                                    <span class="detail-value"><?= htmlspecialchars($review['tanggal'] ?? $review['created_at'] ?? '-') ?></span>
                                </div>

                                <div class="detail-group">
                                    <span class="detail-label">
                                        <i class="fas fa-check-circle info-icon"></i>
                                        Status
                                    </span>
                                    <span class="detail-value">
                                        <span class="badge bg-success">Ditampilkan</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Comment Section -->
                        <div class="mt-4">
                            <div class="detail-label mb-3">
                                <i class="fas fa-comment info-icon"></i>
                                Komentar
                            </div>
                            <div class="comment-box">
                                <?= nl2br(htmlspecialchars($review['komentar'] ?? $review['comment'] ?? 'Tidak ada komentar')) ?>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-4 d-flex gap-2">
                            <a href="review.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

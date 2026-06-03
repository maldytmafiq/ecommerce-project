<?php
require "session.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Skincare Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS/style.css" />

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

        .btn-danger {
            background: linear-gradient(90deg, #f97316 0%, #ea580c 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4);
        }

        .dashboard {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .dashboard-header {
            margin-bottom: 40px;
            color: #333;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #a855f7;
            margin-bottom: 10px;
        }

        .dashboard-header p {
            font-size: 1rem;
            color: #666;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(168, 85, 247, 0.2);
        }

        .stats-card {
            padding: 30px;
            text-align: center;
            background: linear-gradient(135deg, #fce7f3 0%, #f3e8ff 100%);
            border-radius: 20px;
            margin-bottom: 20px;
        }

        .stats-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #ec4899 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats-card h5 {
            margin: 10px 0;
            color: #333;
            font-weight: 600;
        }

        .stats-card p {
            font-size: 2rem;
            font-weight: 700;
            color: #a855f7;
            margin: 0;
        }

        .welcome-card {
            background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .welcome-card h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .welcome-card p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin: 0;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .menu-item {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .menu-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(168, 85, 247, 0.2);
        }

        .menu-item i {
            font-size: 2.5rem;
            color: #a855f7;
            margin-bottom: 15px;
        }

        .menu-item h5 {
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .menu-item p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            margin-top: 50px;
        }

        .footer p {
            margin: 0;
            font-size: 0.9rem;
        }

    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container dashboard">

    <div class="dashboard-header">
        <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
        <p>Kelola toko skincare Anda dengan mudah dan efisien</p>
    </div>

    <div class="welcome-card">
        <h2><i class="fas fa-star"></i> Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Anda telah berhasil login ke panel admin. Kelola produk, pesanan, dan pelanggan dari sini.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <i class="fas fa-cube"></i>
                <h5>Total Produk</h5>
                <p>22</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <i class="fas fa-shopping-cart"></i>
                <h5>Pesanan Baru</h5>
                <p>8</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <i class="fas fa-users"></i>
                <h5>Total Pelanggan</h5>
                <p>156</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <i class="fas fa-dollar-sign"></i>
                <h5>Pendapatan</h5>
                <p>Rp 5.2M</p>
            </div>
        </div>
    </div>

    <div class="card card-custom p-4 mb-4">
        <h3><i class="fas fa-cogs"></i> Menu Manajemen</h3>
        <hr>
        <div class="menu-grid">
            <a class="menu-item" href="produk.php">
                <i class="fas fa-box"></i>
                <h5>Produk</h5>
                <p>Kelola daftar produk skincare</p>
            </a>
            <a class="menu-item" href="kategori.php">
                <i class="fas fa-list"></i>
                <h5>Kategori</h5>
                <p>Atur kategori produk</p>
            </a>
            <a class="menu-item" href="pesanan.php">
                <i class="fas fa-receipt"></i>
                <h5>Pesanan</h5>
                <p>Lihat dan proses pesanan</p>
            </a>
            <div class="menu-item">
                <i class="fas fa-person"></i>
                <h5>Pelanggan</h5>
                <p>Kelola data pelanggan</p>
            </div>
            <div class="menu-item">
                <i class="fas fa-star"></i>
                <h5>Review</h5>
                <p>Lihat ulasan produk</p>
            </div>
            <div class="menu-item">
                <i class="fas fa-sliders-h"></i>
                <h5>Pengaturan</h5>
                <p>Atur preferensi toko</p>
            </div>
        </div>
    </div>

</div>

<div class="footer">
    <p>&copy; 2026 SkinCare Store Admin Panel. All rights reserved.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
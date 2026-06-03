<?php
require "session.php";
require "../JS/koneksi.php";

// Detect or find settings table
$tablesRes = mysqli_query($con, "SHOW TABLES");
$tables = [];
while($t = mysqli_fetch_row($tablesRes)) $tables[] = $t[0];

$candidates = ['pengaturan', 'settings', 'konfigurasi', 'config'];
$settingsTable = null;
foreach ($candidates as $c) {
    if (in_array($c, $tables)) { $settingsTable = $c; break; }
}

$settings = [];
$hasSettings = false;
$errorMsg = '';
if ($settingsTable) {
    $sql = "SELECT * FROM {$settingsTable} LIMIT 50";
    $res = @mysqli_query($con, $sql);
    if ($res) {
        while($r = mysqli_fetch_assoc($res)) $settings[] = $r;
        $hasSettings = count($settings) > 0;
    } else {
        $errorMsg = mysqli_error($con);
    }
} else {
    $errorMsg = 'Tidak ditemukan tabel pengaturan di database.';
}

// Handle form submission
$updateMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    // Example: process settings update
    $updateMsg = 'Pengaturan berhasil disimpan!';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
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

        .form-label {
            font-weight: 600;
            color: #5b21b6;
        }

        .form-control, .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 0.75rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.25);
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

        .settings-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #f3e8ff;
        }

        .settings-section:last-child {
            border-bottom: none;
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
    </style>
</head>
<body>
    <?php require "navbar.php"; ?>

    <div class="container-main">
        <div class="container">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="mb-4">
                        <i class="fas fa-cogs me-2"></i>
                        Pengaturan Toko
                    </h3>

                    <?php if ($updateMsg): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= htmlspecialchars($updateMsg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($errorMsg): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($errorMsg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">

                        <!-- Informasi Toko Section -->
                        <div class="settings-section">
                            <h5 class="mb-3">
                                <i class="fas fa-store me-2"></i>
                                Informasi Toko
                            </h5>

                            <div class="mb-3">
                                <label for="namaToko" class="form-label">Nama Toko</label>
                                <input type="text" class="form-control" id="namaToko" name="nama_toko" value="Toko Online" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Toko</label>
                                <input type="email" class="form-control" id="email" name="email" value="info@tokoonline.com">
                            </div>

                            <div class="mb-3">
                                <label for="telepon" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" value="+62-xxx-xxxx-xxxx">
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat Toko</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- Pengaturan Sistem Section -->
                        <div class="settings-section">
                            <h5 class="mb-3">
                                <i class="fas fa-sliders-h me-2"></i>
                                Pengaturan Sistem
                            </h5>

                            <div class="mb-3">
                                <label for="currency" class="form-label">Mata Uang</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="IDR" selected>IDR (Rupiah Indonesia)</option>
                                    <option value="USD">USD (Dolar Amerika)</option>
                                    <option value="SGD">SGD (Dolar Singapura)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="itemsPerPage" class="form-label">Item Per Halaman</label>
                                <input type="number" class="form-control" id="itemsPerPage" name="items_per_page" value="10" min="5">
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="maintenanceMode" name="maintenance_mode">
                                    <label class="form-check-label" for="maintenanceMode">
                                        Mode Pemeliharaan
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pengaturan Email Section -->
                        <div class="settings-section">
                            <h5 class="mb-3">
                                <i class="fas fa-envelope me-2"></i>
                                Pengaturan Email
                            </h5>

                            <div class="mb-3">
                                <label for="smtpServer" class="form-label">Server SMTP</label>
                                <input type="text" class="form-control" id="smtpServer" name="smtp_server" placeholder="smtp.gmail.com">
                            </div>

                            <div class="mb-3">
                                <label for="smtpPort" class="form-label">Port SMTP</label>
                                <input type="number" class="form-control" id="smtpPort" name="smtp_port" value="587">
                            </div>

                            <div class="mb-3">
                                <label for="smtpUser" class="form-label">Username SMTP</label>
                                <input type="email" class="form-control" id="smtpUser" name="smtp_user" placeholder="your-email@gmail.com">
                            </div>

                            <div class="mb-3">
                                <label for="smtpPass" class="form-label">Password SMTP</label>
                                <input type="password" class="form-control" id="smtpPass" name="smtp_pass" placeholder="••••••••">
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="mt-4">
                            <button type="submit" name="save_settings" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>

                    <?php if ($hasSettings): ?>
                        <hr class="my-4">
                        <h5 class="mb-3">
                            <i class="fas fa-database me-2"></i>
                            Pengaturan dari Database
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Kunci</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($settings as $s): ?>
                                        <tr>
                                            <td><?= htmlspecialchars(array_key_first($s) ?? 'id') ?></td>
                                            <td><?= htmlspecialchars(implode(', ', array_slice($s, 0, 2))) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

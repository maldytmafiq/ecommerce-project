<?php
require "session.php";
require "../JS/koneksi.php";

$userId = $_SESSION['user_id'] ?? null;
$user = null;
if ($userId) {
    $id = (int)$userId;
    $res = mysqli_query($con, "SELECT id, nama, email, created_at FROM users WHERE id = $id");
    if ($res && mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
    }
}

if (!$user) {
    // fallback: try by username
    $uname = mysqli_real_escape_string($con, $_SESSION['username'] ?? '');
    if ($uname !== '') {
        $res = mysqli_query($con, "SELECT id, nama, email, created_at FROM users WHERE nama = '$uname' LIMIT 1");
        if ($res && mysqli_num_rows($res) > 0) $user = mysqli_fetch_assoc($res);
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS/style.css" />
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center">
            <h3><i class="fas fa-user"></i> Profil Admin</h3>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home me-1"></i>
                Kembali ke Dashboard
            </a>
        </div>
        <hr>

        <?php if ($user): ?>
            <table class="table">
                <tr><th>ID</th><td><?= htmlspecialchars($user['id']) ?></td></tr>
                <tr><th>Nama</th><td><?= htmlspecialchars($user['nama']) ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars($user['email'] ?? '-') ?></td></tr>
                <tr><th>Terdaftar</th><td><?= htmlspecialchars($user['created_at'] ?? '-') ?></td></tr>
            </table>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php else: ?>
            <div class="alert alert-warning">Data profil tidak ditemukan.</div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
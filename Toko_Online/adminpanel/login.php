<?php
 session_start();
 require "../JS/koneksi.php";
 $loginSuccess = false;
 $loginError = '';
 $username = '';
 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginbtn'])) {
     $username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
     $password = $_POST['password'];
     $username_safe = mysqli_real_escape_string($con, $_POST['username']);

     $query = mysqli_query($con, "SELECT * FROM users WHERE nama='$username_safe' OR email='$username_safe'");
     if ($query && mysqli_num_rows($query) > 0) {
         $user = mysqli_fetch_assoc($query);
         if (password_verify($password, $user['password'])) {
             $loginSuccess = true;
            session_regenerate_id(true);
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['nama'];
             header('Location: index.php');
             exit;
         } else {
             $loginError = 'Password salah.';
         }
     } else {
         $loginError = 'Username atau email tidak ditemukan.';
     }
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
    <div class="main">
        <div class="login-box">
            <h1>Login Admin</h1>
            <form action="" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($username) ?>" placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                </div>
                <button type="submit" class="btn-submit" name="loginbtn">Login</button>
            </form>
            <p class="login-note">Masuk dengan akun admin Anda untuk melanjutkan.</p>
            <?php if ($loginError !== ''): ?>
                <p class="login-error"><?= $loginError ?></p>
            <?php endif; ?>
            <?php if ($loginSuccess): ?>
                <p class="login-success">berhasil</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
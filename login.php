<?php
session_start();
include 'config/koneksi.php';

$error_message = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Validasi input
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi!';
    } else {
        // Query dengan prepared statement
        $stmt = $conn->prepare("SELECT * FROM ulan_admin WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION['admin'] = $username;
            header("location:admin/dashboard.php");
            exit;
        } else {
            $error_message = 'Username atau password salah!';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - April Setup</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-body">

<!-- LOGIN CONTAINER -->
<div class="login-container">
    <div class="login-box">
        <!-- HEADER -->
        <div class="login-header">
            <div class="login-logo">
                <img src="assets/logo april.png" alt="April Setup">
            </div>
            <h1>Admin Panel</h1>
            <p>April Setup - Manajemen Reservasi</p>
        </div>

        <!-- ERROR MESSAGE -->
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <span class="alert-icon">✕</span>
                <div class="alert-content">
                    <p><?php echo $error_message; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form method="post" class="login-form">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Masukkan username" 
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔐</span>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password" 
                        required
                    >
                </div>
            </div>

            <button type="submit" name="login" class="login-button">
                <span>Masuk ke Admin Panel</span>
                <span class="button-icon">→</span>
            </button>
        </form>

        <!-- FOOTER -->
        <div class="login-footer">
            <p>© 2026 April Setup • Admin Panel</p>
            <a href="index.php" style="display: inline-block; margin-top: 15px; color: #6366f1; text-decoration: none; font-size: 14px;">← Kembali ke Halaman Utama</a>
        </div>
    </div>

    <!-- DECORATIVE ELEMENTS -->
    <div class="login-decoration decoration-1"></div>
    <div class="login-decoration decoration-2"></div>
</div>

</body>
</html>

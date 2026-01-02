<?php
require_once '../config/koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get layanan data
$query = "SELECT * FROM ulan_layanan WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$layanan = mysqli_fetch_assoc($result);

if (!$layanan) {
    header("location:layanan.php");
    exit;
}

$message = '';
$message_type = '';
$deleted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirm = $_POST['confirm'] ?? '';

    if ($confirm === 'yes') {
        $delete_query = "DELETE FROM ulan_layanan WHERE id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($delete_stmt, "i", $id);

        if (mysqli_stmt_execute($delete_stmt)) {
            // AUTO-DELETE PREVIEW: Hapus preview yang terkait dengan layanan yang dihapus
            $layanan_nama = $layanan['nama'];
            $delete_preview = "DELETE FROM ulan_preview WHERE judul LIKE '%$layanan_nama%'";
            mysqli_query($conn, $delete_preview); // Execute optional
            
            $message = "✓ Layanan berhasil dihapus! Preview terkait juga sudah dihapus.";
            $message_type = "success";
            $deleted = true;
        } else {
            $message = "✗ Gagal menghapus data. Silakan coba lagi.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Layanan - Admin April Setup</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .delete-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .delete-icon {
            font-size: 60px;
            text-align: center;
            margin-bottom: 20px;
        }

        .delete-title {
            font-size: 24px;
            font-weight: 900;
            color: #f44336;
            text-align: center;
            margin-bottom: 10px;
        }

        .delete-text {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .info-box {
            background: #f9f9fc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 4px solid #f44336;
        }

        .info-box p {
            margin: 0 0 8px 0;
            color: #333;
            font-size: 14px;
        }

        .info-box strong {
            color: #f44336;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(244, 67, 54, 0.3);
        }

        .btn-cancel {
            background: #f0f0f0;
            color: #333;
        }

        .btn-cancel:hover {
            background: #e0e0e0;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert.success {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        .success-message {
            text-align: center;
            margin-top: 30px;
        }

        .success-message p {
            color: #4caf50;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .return-btn {
            background: linear-gradient(135deg, #5865F2 0%, #4752C4 100%);
            color: white;
        }

        .return-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(88, 101, 242, 0.3);
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="sidebar-logo">
                    <img src="../assets/logo.png" alt="Logo">
                    <span>Admin</span>
                </a>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span>
                    <span class="nav-label">Dashboard</span>
                </a>
                <a href="reservasi.php" class="nav-item">
                    <span class="nav-icon">📝</span>
                    <span class="nav-label">Reservasi</span>
                </a>
                <a href="layanan.php" class="nav-item active">
                    <span class="nav-icon">💼</span>
                    <span class="nav-label">Layanan</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="../logout.php" class="logout-btn">
                    <span class="nav-icon">🚪</span>
                    <span class="nav-label">Keluar</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">
            <!-- TOPBAR -->
            <div class="admin-topbar">
                <div class="topbar-left">
                    <h1>Hapus Layanan</h1>
                    <p class="topbar-subtitle">Tindakan ini tidak dapat dibatalkan</p>
                </div>
                <div class="admin-profile">
                    <div class="profile-avatar">👤</div>
                    <div class="profile-info">
                        <p class="profile-name"><?php echo isset($_SESSION['admin']) ? htmlspecialchars($_SESSION['admin']) : 'Admin'; ?></p>
                        <p class="profile-role">Administrator</p>
                    </div>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="admin-content">
                <div class="delete-container">
                    <?php if ($deleted): ?>
                        <div class="alert success">
                            ✓ Layanan berhasil dihapus!
                        </div>
                        <div class="success-message">
                            <div style="font-size: 50px; margin-bottom: 15px;">✅</div>
                            <p>Layanan "<?php echo htmlspecialchars($layanan['nama']); ?>" telah dihapus dari sistem.</p>
                            <a href="layanan.php" class="btn return-btn">← Kembali ke Daftar Layanan</a>
                        </div>
                    <?php else: ?>
                        <div class="delete-icon">⚠️</div>
                        <div class="delete-title">Hapus Layanan?</div>
                        <div class="delete-text">
                            Data layanan yang dihapus <strong>tidak dapat dipulihkan</strong>. Apakah Anda yakin ingin melanjutkan?
                        </div>

                        <div class="info-box">
                            <p><strong>Nama Paket:</strong> <?php echo htmlspecialchars($layanan['nama']); ?></p>
                            <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($layanan['deskripsi']); ?></p>
                            <p><strong>Harga:</strong> Rp <?php echo number_format($layanan['harga'], 0, ',', '.'); ?></p>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="confirm" value="yes">
                            <div class="action-buttons">
                                <button type="submit" class="btn btn-danger">🗑️ Ya, Hapus Sekarang</button>
                                <a href="layanan.php" class="btn btn-cancel">✕ Batal</a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

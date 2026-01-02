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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $harga = $_POST['harga'] ?? 0;
    $fitur_input = $_POST['fitur'] ?? '';
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    // Convert fitur dari textarea (baris per baris) ke JSON
    $fitur_array = array_filter(array_map('trim', explode("\n", $fitur_input)));
    $fitur_json = json_encode($fitur_array);

    $update_query = "UPDATE ulan_layanan SET nama = ?, deskripsi = ?, harga = ?, fitur = ?, is_popular = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ssisii", $nama, $deskripsi, $harga, $fitur_json, $is_popular, $id);

    if (mysqli_stmt_execute($update_stmt)) {
        // AUTO-UPDATE PREVIEW: Update judul preview jika nama layanan berubah
        $old_nama = $layanan['nama'];
        if ($nama !== $old_nama) {
            $update_preview = "UPDATE ulan_preview SET judul = REPLACE(judul, '$old_nama', '$nama') WHERE judul LIKE '%$old_nama%'";
            mysqli_query($conn, $update_preview); // Execute optional
        }
        
        $message = "✓ Layanan berhasil diperbarui! Preview juga sudah diupdate jika ada perubahan nama.";
        $message_type = "success";
        // Refresh data
        $query = "SELECT * FROM ulan_layanan WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $layanan = mysqli_fetch_assoc($result);
    } else {
        $message = "✗ Gagal memperbarui data. Silakan coba lagi.";
        $message_type = "error";
    }
}

// Parse fitur untuk form
$fitur = json_decode($layanan['fitur'], true);
$fitur_text = is_array($fitur) ? implode("\n", $fitur) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - Admin April Setup</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5865F2;
            box-shadow: 0 0 0 3px rgba(88, 101, 242, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #5865F2 0%, #4752C4 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(88, 101, 242, 0.3);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        .btn-secondary:hover {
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

        .alert.error {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }

        .info-box {
            background: #f9f9fc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #5865F2;
        }

        .info-box p {
            margin: 0;
            color: #666;
            font-size: 13px;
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
                    <h1>Edit Layanan</h1>
                    <p class="topbar-subtitle">Perbarui informasi layanan/paket</p>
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
                <div class="dashboard-section" style="max-width: 700px;">
                    <?php if ($message): ?>
                    <div class="alert <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label for="nama">Nama Paket *</label>
                            <input 
                                type="text" 
                                id="nama" 
                                name="nama" 
                                value="<?php echo htmlspecialchars($layanan['nama']); ?>" 
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <input 
                                type="text" 
                                id="deskripsi" 
                                name="deskripsi" 
                                value="<?php echo htmlspecialchars($layanan['deskripsi']); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="harga">Harga (Rupiah) *</label>
                            <input 
                                type="number" 
                                id="harga" 
                                name="harga" 
                                value="<?php echo $layanan['harga']; ?>" 
                                required
                                min="0"
                            >
                        </div>

                        <div class="form-group">
                            <label for="fitur">Fitur (Satu baris per fitur) *</label>
                            <textarea 
                                id="fitur" 
                                name="fitur" 
                                required
                            ><?php echo htmlspecialchars($fitur_text); ?></textarea>
                            <div style="font-size: 12px; color: #999; margin-top: 8px;">
                                💡 Masukkan setiap fitur pada baris baru
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input 
                                    type="checkbox" 
                                    id="is_popular" 
                                    name="is_popular" 
                                    <?php echo $layanan['is_popular'] ? 'checked' : ''; ?>
                                >
                                <label for="is_popular" style="margin: 0;">Tandai sebagai Paket Populer</label>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                            <a href="layanan.php" class="btn btn-secondary">← Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

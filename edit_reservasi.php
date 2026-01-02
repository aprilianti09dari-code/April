<?php
require_once '../config/koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get reservasi data
$query = "SELECT * FROM ulan_reservasi WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$reservasi = mysqli_fetch_assoc($result);

if (!$reservasi) {
    header("location:reservasi.php");
    exit;
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    $catatan = $_POST['catatan'] ?? '';

    $update_query = "UPDATE ulan_reservasi SET status = ?, catatan = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ssi", $status, $catatan, $id);

    if (mysqli_stmt_execute($update_stmt)) {
        $message = "✓ Data reservasi berhasil diperbarui!";
        $message_type = "success";
        $reservasi['status'] = $status;
        $reservasi['catatan'] = $catatan;
    } else {
        $message = "✗ Gagal memperbarui data. Silakan coba lagi.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservasi - Admin April Setup</title>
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
        .form-group select,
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
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5865F2;
            box-shadow: 0 0 0 3px rgba(88, 101, 242, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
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

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            background: #f9f9fc;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            color: #999;
            font-size: 12px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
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
                <a href="reservasi.php" class="nav-item active">
                    <span class="nav-icon">📝</span>
                    <span class="nav-label">Reservasi</span>
                </a>
                <a href="layanan.php" class="nav-item">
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
                    <h1>Edit Reservasi #<?php echo $reservasi['id']; ?></h1>
                    <p class="topbar-subtitle">Perbarui status dan catatan reservasi</p>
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
                <?php if ($message): ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
                <?php endif; ?>

                <div class="dashboard-section">
                    <!-- RESERVASI INFO -->
                    <h3 style="margin-bottom: 25px; color: #333; font-size: 18px; border-bottom: 2px solid #5549d9; padding-bottom: 10px;">📋 Data Reservasi User</h3>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Nama Klien</span>
                            <span class="info-value"><?php echo htmlspecialchars($reservasi['nama']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">WhatsApp</span>
                            <span class="info-value">
                                <a href="https://wa.me/<?php echo str_replace('+', '', htmlspecialchars($reservasi['wa'])); ?>" target="_blank" style="color: #25D366; text-decoration: none; font-weight: bold;">
                                    <?php echo htmlspecialchars($reservasi['wa']); ?> 📱
                                </a>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Paket</span>
                            <span class="info-value" style="font-weight: bold; color: #5549d9;"><?php echo htmlspecialchars($reservasi['paket']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tanggal Reservasi</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($reservasi['tanggal'])); ?></span>
                        </div>
                    </div>

                    <!-- KEBUTUHAN DETAIL -->
                    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 4px solid #5549d9; margin: 25px 0;">
                        <h4 style="margin-top: 0; color: #333; font-size: 15px;">📝 Detail Kebutuhan Server:</h4>
                        
                        <?php
                        // Parse kebutuhan string - clean up \r\n
                        $kebutuhan = $reservasi['kebutuhan'];
                        // Replace \r\n with actual line breaks for regex parsing
                        $kebutuhan_clean = str_replace(['\r\n', '\r', '\n', '\\r\\n'], "\n", $kebutuhan);
                        
                        // Extract fields
                        $nama_server = '';
                        $tujuan = '';
                        $warna = '';
                        $notes = '';
                        
                        // Split by Nama Server, Tujuan, Warna, Notes
                        if (preg_match('/Nama Server:\s*(.+?)(?=Tujuan:|$)/is', $kebutuhan_clean, $m)) $nama_server = trim($m[1]);
                        if (preg_match('/Tujuan:\s*(.+?)(?=Warna:|$)/is', $kebutuhan_clean, $m)) $tujuan = trim($m[1]);
                        if (preg_match('/Warna:\s*(.+?)(?=Notes:|$)/is', $kebutuhan_clean, $m)) $warna = trim($m[1]);
                        if (preg_match('/Notes:\s*(.+?)$/is', $kebutuhan_clean, $m)) $notes = trim($m[1]);
                        ?>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                            <!-- Nama Server -->
                            <div style="background: white; padding: 15px; border-radius: 6px; border-left: 4px solid #5549d9;">
                                <p style="margin: 0 0 8px 0; color: #666; font-size: 12px; font-weight: bold; text-transform: uppercase;">🏷️ Nama Server</p>
                                <p style="margin: 0; color: #333; font-size: 16px; font-weight: bold; word-break: break-word;">
                                    <?php echo !empty($nama_server) ? htmlspecialchars($nama_server) : '<span style="color: #999;">-</span>'; ?>
                                </p>
                            </div>
                            
                            <!-- Tujuan -->
                            <div style="background: white; padding: 15px; border-radius: 6px; border-left: 4px solid #f59e0b;">
                                <p style="margin: 0 0 8px 0; color: #666; font-size: 12px; font-weight: bold; text-transform: uppercase;">🎯 Tujuan</p>
                                <p style="margin: 0; color: #333; font-size: 16px; font-weight: bold; word-break: break-word;">
                                    <?php echo !empty($tujuan) ? htmlspecialchars($tujuan) : '<span style="color: #999;">-</span>'; ?>
                                </p>
                            </div>
                            
                            <!-- Warna -->
                            <div style="background: white; padding: 15px; border-radius: 6px; border-left: 4px solid #10b981;">
                                <p style="margin: 0 0 8px 0; color: #666; font-size: 12px; font-weight: bold; text-transform: uppercase;">🎨 Warna</p>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <?php if (!empty($warna)): ?>
                                        <?php 
                                        // Try to detect if it's a hex color
                                        $color_hex = $warna;
                                        if (preg_match('/#[0-9A-Fa-f]{6}/', $warna, $m)) {
                                            $color_hex = $m[0];
                                        }
                                        ?>
                                        <div style="width: 30px; height: 30px; border-radius: 4px; background-color: <?php echo htmlspecialchars($color_hex); ?>; border: 2px solid #ddd;"></div>
                                        <p style="margin: 0; color: #333; font-size: 14px; font-weight: bold; word-break: break-word;">
                                            <?php echo htmlspecialchars($warna); ?>
                                        </p>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Notes -->
                            <div style="background: white; padding: 15px; border-radius: 6px; border-left: 4px solid #3b82f6; grid-column: span 2;">
                                <p style="margin: 0 0 8px 0; color: #666; font-size: 12px; font-weight: bold; text-transform: uppercase;">📌 Catatan Tambahan</p>
                                <p style="margin: 0; color: #333; font-size: 14px; line-height: 1.5; word-break: break-word;">
                                    <?php echo !empty($notes) ? nl2br(htmlspecialchars($notes)) : '<span style="color: #999;">-</span>'; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FOTO LOGO -->
                    <?php if (!empty($reservasi['logo'])): ?>
                    <div style="background: #f0f7ff; padding: 20px; border-radius: 8px; border-left: 4px solid #0066cc; margin: 25px 0;">
                        <h4 style="margin-top: 0; color: #333; font-size: 15px;">🖼️ Foto Logo / Referensi yang Dikirim:</h4>
                        <div style="display: grid; gap: 15px;">
                            <div style="background: white; padding: 15px; border-radius: 6px; border: 1px solid #ddd;">
                                <img src="../<?php echo htmlspecialchars($reservasi['logo']); ?>" alt="Logo User" style="max-width: 100%; max-height: 300px; border-radius: 6px; display: block;">
                            </div>
                            <div>
                                <a href="../<?php echo htmlspecialchars($reservasi['logo']); ?>" download style="display: inline-block; background: #0066cc; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: all 0.3s;">
                                    ⬇️ Download Foto
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- TANGGAL MULAI & SELESAI -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin: 25px 0;">
                        <div style="background: #fff9e6; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;">
                            <p style="margin: 0 0 5px 0; color: #666; font-size: 12px; font-weight: bold;">📅 Tanggal Mulai</p>
                            <p style="margin: 0; color: #333; font-size: 18px; font-weight: bold;"><?php echo date('d/m/Y', strtotime($reservasi['tanggal_mulai'])); ?></p>
                        </div>
                        <div style="background: #e6f9ff; padding: 15px; border-radius: 8px; border-left: 4px solid #0099ff;">
                            <p style="margin: 0 0 5px 0; color: #666; font-size: 12px; font-weight: bold;">📅 Tanggal Selesai</p>
                            <p style="margin: 0; color: #333; font-size: 18px; font-weight: bold;"><?php echo date('d/m/Y', strtotime($reservasi['tanggal_selesai'])); ?></p>
                        </div>
                    </div>

                    <hr style="margin: 30px 0; border: none; border-top: 2px solid #e5e5e5;">

                    <!-- UPDATE FORM -->
                    <h3 style="margin-bottom: 20px; color: #333; font-size: 18px;">⚙️ Update Status & Catatan</h3>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="status">Status Reservasi *</label>
                            <select name="status" id="status" required style="border-left: 4px solid #5549d9;">
                                <option value="Menunggu" <?php echo $reservasi['status'] == 'Menunggu' ? 'selected' : ''; ?>>⏳ Menunggu</option>
                                <option value="Diproses" <?php echo $reservasi['status'] == 'Diproses' ? 'selected' : ''; ?>>🔄 Diproses</option>
                                <option value="Selesai" <?php echo $reservasi['status'] == 'Selesai' ? 'selected' : ''; ?>>✅ Selesai</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="catatan">Catatan Internal (Private - Tidak dilihat user)</label>
                            <textarea name="catatan" id="catatan" placeholder="Tambahkan catatan tentang reservasi ini..." style="min-height: 100px;"><?php echo htmlspecialchars($reservasi['catatan'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                            <a href="reservasi.php" class="btn btn-secondary">← Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

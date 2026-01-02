<?php
require_once '../config/koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

// Get layanan data dari database
$result = mysqli_query($conn, "SELECT * FROM ulan_layanan ORDER BY id ASC");
$total_layanan = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - Admin April Setup</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        * { color: #1a1a1a; }
        .admin-sidebar, .admin-sidebar * { color: white; }
        
        .action-link {
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
            margin: 3px 0;
            transition: all 0.3s ease;
        }

        .action-link.edit {
            background: rgba(85, 73, 217, 0.15);
            color: #5549d9;
        }

        .action-link.edit:hover {
            background: #5549d9;
            color: white;
        }

        .action-link.delete {
            background: rgba(244, 67, 54, 0.15);
            color: #f44336;
        }

        .action-link.delete:hover {
            background: #f44336;
            color: white;
        }

        .add-btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(85, 73, 217, 0.3);
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="sidebar-logo">
                    <div style="width:50px; height:50px; background:linear-gradient(135deg, #5549d9 0%, #6b22d9 100%); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:28px; color:white;">⚙️</div>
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
                <a href="preview.php" class="nav-item">
                    <span class="nav-icon">📸</span>
                    <span class="nav-label">Preview Server</span>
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
                    <h1>Kelola Layanan</h1>
                    <p class="topbar-subtitle">Paket Discord Setup kami</p>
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
                <a href="tambah_layanan.php" class="add-btn">➕ Tambah Layanan Baru</a>

                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Daftar Layanan Kami</h2>
                    </div>

                    <?php if ($total_layanan > 0): ?>
                    <div style="margin-top: 20px;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                            <?php while ($layanan = mysqli_fetch_assoc($result)): 
                                $fitur = json_decode($layanan['fitur'], true);
                                $is_popular = $layanan['is_popular'] ? true : false;
                            ?>
                            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); <?php echo $is_popular ? 'border: 2px solid #5549d9; box-shadow: 0 8px 25px rgba(85, 73, 217, 0.2);' : ''; ?>">
                                <?php if ($is_popular): ?>
                                <div style="background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%); color: white; padding: 6px 12px; border-radius: 6px; display: inline-block; font-size: 11px; font-weight: 800; margin-bottom: 10px; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);">⭐ POPULER</div>
                                <?php endif; ?>
                                <h3 style="color: #333; margin: 0 0 10px 0; font-weight: 900;"><?php echo htmlspecialchars($layanan['nama']); ?></h3>
                                <p style="font-size: 12px; color: #444; margin: 0 0 15px 0; font-weight: 500;"><?php echo htmlspecialchars($layanan['deskripsi']); ?></p>
                                <div style="font-size: 24px; font-weight: 900; color: #5549d9; margin-bottom: 20px;">
                                    Rp <?php echo number_format($layanan['harga'], 0, ',', '.'); ?>
                                </div>
                                <ul style="list-style: none; padding: 0; margin: 0 0 20px 0;">
                                    <?php if (is_array($fitur)): ?>
                                        <?php foreach ($fitur as $f): ?>
                                        <li style="padding: 8px 0; color: #333; font-size: 13px; font-weight: 500;">✓ <?php echo htmlspecialchars($f); ?></li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                                <div style="display: flex; gap: 10px;">
                                    <a href="edit_layanan.php?id=<?php echo $layanan['id']; ?>" style="flex: 1; padding: 10px; text-align: center; background: rgba(85, 73, 217, 0.15); color: #5549d9; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 12px;">✏️ Edit</a>
                                    <a href="hapus_layanan.php?id=<?php echo $layanan['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');" style="flex: 1; padding: 10px; text-align: center; background: rgba(244, 67, 54, 0.15); color: #f44336; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 12px;">🗑️ Hapus</a>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #999;">
                        <p style="font-size: 16px; margin-bottom: 10px;">📭 Belum ada layanan</p>
                        <p style="font-size: 13px;">
                            <a href="tambah_layanan.php" style="color: #5549d9; text-decoration: none; font-weight: 700;">Buat layanan pertama Anda →</a>
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

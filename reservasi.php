<?php
require_once '../config/koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

$filter_paket = isset($_GET['paket']) ? $_GET['paket'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$where = "1=1";
if ($filter_paket) {
    $where .= " AND paket = '" . mysqli_real_escape_string($conn, $filter_paket) . "'";
}
if ($filter_status) {
    $where .= " AND status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";
}
if ($search) {
    $where .= " AND (nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%' OR wa LIKE '%" . mysqli_real_escape_string($conn, $search) . "%')";
}

$result = mysqli_query($conn, "SELECT * FROM ulan_reservasi WHERE $where ORDER BY id DESC");
$total_reservasi = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi - Admin April Setup</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        * { color: #1a1a1a; }
        .admin-sidebar, .admin-sidebar * { color: white; }
        .status-menunggu { background: #fbbf24; color: #78350f; font-weight: 700; }
        .status-diproses { background: #3b82f6; color: white; font-weight: 700; }
        .status-selesai { background: #10b981; color: white; font-weight: 700; }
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
                <a href="reservasi.php" class="nav-item active">
                    <span class="nav-icon">📝</span>
                    <span class="nav-label">Reservasi</span>
                </a>
                <a href="layanan.php" class="nav-item">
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
                    <h1>Kelola Reservasi</h1>
                    <p class="topbar-subtitle" style="font-weight:600; color:#333;">Total: <?php echo $total_reservasi; ?> Reservasi</p>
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
                <!-- FILTERS & SEARCH -->
                <div class="dashboard-section" style="margin-bottom:30px;">
                    <form method="GET" style="display:flex; gap:15px; flex-wrap:wrap;">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Cari nama atau WhatsApp..." 
                            value="<?php echo htmlspecialchars($search); ?>"
                            style="padding:10px 15px; border:1px solid #ddd; border-radius:8px; flex:1; min-width:200px;"
                        >

                        <select 
                            name="paket" 
                            style="padding:10px 15px; border:1px solid #ddd; border-radius:8px; background:white; cursor:pointer;"
                        >
                            <option value="">Semua Paket</option>
                            <option value="Basic" <?php echo $filter_paket == 'Basic' ? 'selected' : ''; ?>>Basic - 35K</option>
                            <option value="Standard" <?php echo $filter_paket == 'Standard' ? 'selected' : ''; ?>>Standard - 100K</option>
                            <option value="Pro" <?php echo $filter_paket == 'Pro' ? 'selected' : ''; ?>>Pro - 170K</option>
                            <option value="Elite" <?php echo $filter_paket == 'Elite' ? 'selected' : ''; ?>>Elite - 300K</option>
                        </select>

                        <select 
                            name="status" 
                            style="padding:10px 15px; border:1px solid #ddd; border-radius:8px; background:white; cursor:pointer;"
                        >
                            <option value="">Semua Status</option>
                            <option value="Menunggu" <?php echo $filter_status == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                            <option value="Diproses" <?php echo $filter_status == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                            <option value="Selesai" <?php echo $filter_status == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>

                        <button 
                            type="submit" 
                            style="padding:10px 25px; background:linear-gradient(135deg, #5549d9 0%, #6b22d9 100%); color:white; border:none; border-radius:8px; font-weight:700; cursor:pointer; transition:all 0.3s ease; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);"
                        >
                            🔍 Filter
                        </button>

                        <a 
                            href="reservasi.php" 
                            style="padding:10px 25px; background:#f0f0f0; color:#333; border:none; border-radius:8px; font-weight:600; cursor:pointer; text-decoration:none; transition:all 0.3s ease; display:inline-block;"
                        >
                            Reset
                        </a>
                    </form>
                </div>

                <!-- RESERVASI TABLE -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Daftar Reservasi</h2>
                    </div>

                    <?php if ($total_reservasi > 0): ?>
                    <div class="recent-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>WhatsApp</th>
                                    <th>Paket</th>
                                    <th>Kebutuhan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><strong>#<?php echo $row['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <a href="https://wa.me/<?php echo str_replace('+', '', htmlspecialchars($row['wa'])); ?>" target="_blank" style="color:#5549d9; text-decoration:none; font-weight:700;">
                                            <?php echo htmlspecialchars($row['wa']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge-paket"><?php echo htmlspecialchars($row['paket']); ?></span>
                                    </td>
                                    <td>
                                        <div style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                            <?php echo htmlspecialchars(substr($row['kebutuhan'], 0, 30)); ?>...
                                        </div>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit_reservasi.php?id=<?php echo $row['id']; ?>" class="action-btn edit">✏️ Edit</a>
                                        <a href="delete_reservasi.php?id=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Yakin ingin menghapus?');">🗑️ Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div style="text-align:center; padding:40px; color:#999;">
                        <p style="font-size:16px; margin-bottom:10px;">📭 Tidak ada reservasi ditemukan</p>
                        <p style="font-size:13px;">Coba ubah filter atau pencarian Anda</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

<?php
session_start();
include '../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

$admin_name = $_SESSION['admin'];

// Get statistics
$total_reservasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ulan_reservasi"))['count'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ulan_reservasi WHERE status='Menunggu'"))['count'];
$diproses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ulan_reservasi WHERE status='Diproses'"))['count'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ulan_reservasi WHERE status='Selesai'"))['count'];

// Get recent reservations
$reservasi_query = mysqli_query($conn, "SELECT * FROM ulan_reservasi ORDER BY id DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - April Setup</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        * {
            color: #ffffffff;
        }

        .dashboard-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 45px;
            margin-bottom: 40px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
        }

        .dashboard-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 40px;
            font-weight: 900;
            margin: 0 0 10px 0;
            letter-spacing: -1px;
        }

        .hero-text p {
            font-size: 16px;
            opacity: 0.95;
            margin: 0;
            line-height: 1.6;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .hero-stat {
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-stat-value {
            font-size: 32px;
            font-weight: 900;
            color: white;
            display: block;
        }

        .hero-stat-label {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 5px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .hero-graphic {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .graphic-circle {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 100px;
            animation: float 3s ease-in-out infinite;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(255, 253, 253, 0.08);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
            border-color: #e0e0e0;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .stat-label {
            font-size: 14px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 42px;
            font-weight: 900;
            color: #1a1a1a;
            margin: 10px 0 0 0;
            line-height: 1;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-icon.blue { background: #e3f2fd; }
        .stat-icon.yellow { background: #fff3cd; }
        .stat-icon.orange { background: #ffe0b2; }
        .stat-icon.green { background: #c8e6c9; }

        .stat-trend {
            font-size: 12px;
            font-weight: 600;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
            color: #27ae60;
        }

        .recent-section {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #f0f0f0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f5f5f5;
        }

        .section-header h2 {
            font-size: 24px;
            font-weight: 900;
            color: #1a1a1a;
            margin: 0;
        }

        .view-all-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.3s;
        }

        .view-all-btn:hover {
            transform: translateX(5px);
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-table thead {
            background: #f8f9fa;
        }

        .recent-table th {
            padding: 16px;
            text-align: left;
            font-weight: 700;
            font-size: 13px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e0e0e0;
        }

        .recent-table td {
            padding: 18px 16px;
            border-bottom: 1px solid #f0f0f0;
            color: #1a1a1a;
            font-weight: 500;
        }

        .recent-table tbody tr:hover {
            background: #f8f9fa;
        }

        .recent-table strong {
            color: #1a1a1a;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-menunggu {
            background: #fbbf24;
            color: #78350f;
        }

        .status-diproses {
            background: #3b82f6;
            color: white;
        }

        .status-selesai {
            background: #10b981;
            color: white;
        }

        .badge-paket {
            display: inline-block;
            padding: 6px 12px;
            background: #f0f0f0;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #333;
        }

        .action-btn {
            padding: 6px 12px;
            margin-right: 8px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            transition: all 0.2s;
        }

        .action-btn.edit {
            background: #e3f2fd;
            color: #1565c0;
        }

        .action-btn.edit:hover {
            background: #1565c0;
            color: white;
        }

        .action-btn.delete {
            background: #ffebee;
            color: #c62828;
        }

        .action-btn.delete:hover {
            background: #c62828;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 15px;
        }

        .empty-state p {
            font-size: 16px;
            color: #999;
        }

        @media (max-width: 768px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .hero-graphic {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-text h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body class="admin-body">

<!-- ADMIN CONTAINER -->
<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <span style="font-size: 24px; display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px;">⚙️</span>
                <div>
                    <div style="font-weight: 800; font-size: 16px; letter-spacing: 0.5px; color: white;">April</div>
                    <div style="font-size: 10px; opacity: 0.8; letter-spacing: 0.5px; color: #faf7f7ff;">ADMIN</div>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active">
                <span class="nav-icon">📊</span>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="reservasi.php" class="nav-item">
                <span class="nav-icon">📋</span>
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
                <span class="nav-label">Logout</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <!-- TOP BAR -->
        <div class="admin-topbar">
            <div class="topbar-left">
                <h1 style="color: #1a1a1a;">Dashboard</h1>
                <p class="topbar-subtitle">Kelola reservasi dan layanan Anda dengan mudah</p>
            </div>
            <div class="topbar-right">
                <div class="admin-profile">
                    <div class="profile-avatar">👤</div>
                    <div class="profile-info">
                        <p class="profile-name" style="color: #1a1a1a;"><?php echo ucfirst($admin_name); ?></p>
                        <p class="profile-role">Administrator</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="admin-content">
            <!-- HERO SECTION -->
            <div class="dashboard-hero">
                <div class="hero-content">
                    <div class="hero-text">
                        <h1>Selamat Datang, <?php echo ucfirst($admin_name); ?>! 👋</h1>
                        <p>Anda memiliki <?php echo $total_reservasi; ?> reservasi total dengan <?php echo $menunggu; ?> reservasi yang menunggu untuk diproses. Mari kita mulai!</p>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-stat-value"><?php echo $total_reservasi; ?></span>
                                <span class="hero-stat-label">Total Reservasi</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-value"><?php echo $menunggu; ?></span>
                                <span class="hero-stat-label">Menunggu Proses</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-value"><?php echo $diproses; ?></span>
                                <span class="hero-stat-label">Sedang Diproses</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-value"><?php echo $selesai; ?></span>
                                <span class="hero-stat-label">Selesai</span>
                            </div>
                        </div>
                    </div>
                    <div class="hero-graphic">
                        <div class="graphic-circle">📊</div>
                    </div>
                </div>
            </div>

            <!-- STATS GRID -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <p class="stat-label">📊 Total Reservasi</p>
                            <h3 class="stat-value"><?php echo $total_reservasi; ?></h3>
                        </div>
                        <div class="stat-icon blue">📊</div>
                    </div>
                    <div class="stat-trend">↗ Semua reservasi yang masuk</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <p class="stat-label">⏳ Menunggu Proses</p>
                            <h3 class="stat-value"><?php echo $menunggu; ?></h3>
                        </div>
                        <div class="stat-icon yellow">⏳</div>
                    </div>
                    <div class="stat-trend">Perlu diproses segera</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <p class="stat-label">⚙️ Sedang Diproses</p>
                            <h3 class="stat-value"><?php echo $diproses; ?></h3>
                        </div>
                        <div class="stat-icon orange">⚙️</div>
                    </div>
                    <div class="stat-trend">Sedang dikerjakan tim</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <p class="stat-label">✅ Selesai</p>
                            <h3 class="stat-value"><?php echo $selesai; ?></h3>
                        </div>
                        <div class="stat-icon green">✅</div>
                    </div>
                    <div class="stat-trend">Reservasi yang sudah rampung</div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>

<?php
// Header component
include_once __DIR__ . '/../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'April Setup | Jasa Pembuatan Server Discord'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* STATUS RESERVASI WIDGET STYLES */
        .status-widget {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .status-widget:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        .status-icon {
            font-size: 18px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .status-text {
            font-size: 12px;
            color: white;
            font-weight: 600;
        }

        .status-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .status-modal.active {
            display: flex;
        }

        .status-modal-content {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 500px;
            width: 95%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .status-header {
            font-size: 26px;
            font-weight: 900;
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }

        .status-subtitle {
            font-size: 13px;
            color: #999;
            text-align: center;
            margin-bottom: 25px;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .status-input {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .status-input:focus {
            outline: none;
            border-color: #5549d9;
            box-shadow: 0 0 0 3px rgba(85, 73, 217, 0.1);
        }

        .status-btn {
            background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .status-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(85, 73, 217, 0.4);
        }

        .status-result {
            margin-top: 20px;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .status-result.pending {
            background: #fff3cd;
            border: 2px solid #ffc107;
        }

        .status-result.diproses {
            background: #cfe2ff;
            border: 2px solid #0d6efd;
        }

        .status-result.selesai {
            background: #d1e7dd;
            border: 2px solid #198754;
        }

        .status-result-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .status-result-info {
            font-size: 13px;
            margin: 5px 0;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-menunggu {
            background: #ffc107;
            color: white;
        }

        .badge-diproses {
            background: #0d6efd;
            color: white;
        }

        .badge-selesai {
            background: #198754;
            color: white;
        }

        .status-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 32px;
            height: 32px;
            background: #f0f0f0;
            border: none;
            border-radius: 6px;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .status-close:hover {
            background: #e0e0e0;
        }

        .status-empty {
            text-align: center;
            padding: 20px;
            color: #999;
        }

        .status-error {
            background: #f8d7da;
            border: 2px solid #f5c6cb;
            color: #721c24;
        }

        /* MOBILE RESPONSIVE IMPROVEMENTS */
        @media (max-width: 768px) {
            .status-modal-content {
                padding: 30px;
                max-width: 100%;
                width: 90%;
                border-radius: 14px;
            }

            .status-header {
                font-size: 22px;
                margin-bottom: 8px;
            }

            .status-subtitle {
                font-size: 12px;
                margin-bottom: 20px;
            }

            .status-input {
                font-size: 16px !important;
                padding: 12px !important;
                min-height: 44px !important;
            }

            .status-btn {
                min-height: 44px;
                font-size: 14px;
            }

            .status-close {
                width: 40px;
                height: 40px;
                top: 10px;
                right: 10px;
                font-size: 24px;
            }

            .status-widget {
                padding: 6px 12px;
                font-size: 12px;
                gap: 6px;
            }

            .status-icon {
                font-size: 16px;
            }

            .status-text {
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .status-modal-content {
                padding: 20px;
                width: 95%;
                max-height: 80vh;
            }

            .status-header {
                font-size: 18px;
                margin-bottom: 6px;
            }

            .status-subtitle {
                font-size: 11px;
                margin-bottom: 15px;
            }

            .status-form {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .status-input {
                font-size: 16px !important;
                padding: 10px !important;
                min-height: 44px !important;
                border-radius: 8px;
            }

            .status-btn {
                padding: 12px 16px !important;
                min-height: 44px !important;
                font-size: 13px;
                border-radius: 8px;
            }

            .status-close {
                width: 36px;
                height: 36px;
                top: 8px;
                right: 8px;
                font-size: 20px;
            }

            .status-result-item {
                padding: 12px;
                font-size: 13px;
            }

            .status-result-label {
                font-size: 11px;
            }

            .status-result-value {
                font-size: 13px;
            }

            /* Navbar adjustments for mobile */
            .navbar-nav {
                flex-wrap: wrap;
                gap: 8px;
            }

            .nav-link {
                padding: 8px 12px;
                font-size: 12px;
                min-height: 40px;
            }

            .status-widget {
                padding: 5px 10px;
                font-size: 11px;
                gap: 4px;
            }
        }
    </style>

</head>
<body>

<!-- STATUS RESERVASI MODAL -->
<div id="statusModal" class="status-modal">
    <div class="status-modal-content" style="position: relative;">
        <button class="status-close" onclick="closeStatusModal()">&times;</button>
        <div class="status-header">📋 Cek Status Reservasi</div>
        <div class="status-subtitle">Masukan nama dan nomor telepon Anda</div>

        <div class="status-form">
            <input type="text" id="statusNama" class="status-input" placeholder="Nama lengkap" autocomplete="off">
            <input type="text" id="statusNomor" class="status-input" placeholder="Nomor telepon (08...)" autocomplete="off">
            <button class="status-btn" onclick="checkStatus()">🔍 Cari Status</button>
        </div>

        <div id="statusContent"></div>
    </div>
</div>

<!-- NAVBAR -->
<header class="navbar">
    <div class="navbar-container">
        <div class="logo">
            <img src="assets/logo april.png" alt="April Setup" class="logo-img">
            <div class="logo-info">
                <span class="logo-text">April Setup</span>
                <span class="logo-subtitle">Discord Services</span>
            </div>
        </div>
        <nav class="navbar-nav">
            <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <span>🏠</span> Home
            </a>
            <a href="layanan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'layanan.php' ? 'active' : ''; ?>">
                <span>💼</span> Layanan
            </a>
            <a href="reservasi.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reservasi.php' ? 'active' : ''; ?>">
                <span>📝</span> Reservasi
            </a>
            <a href="preview.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'preview.php' ? 'active' : ''; ?>">
                <span>🖼️</span> Preview
            </a>
            <a href="profil.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : ''; ?>">
                <span>👥</span> Profil
            </a>
            
            <!-- STATUS RESERVASI WIDGET -->
            <div class="status-widget" onclick="openStatusModal()" title="Cek status reservasi Anda">
                <span class="status-icon">📊</span>
                <span class="status-text">Cek Status</span>
            </div>

            <a href="login.php" class="nav-link login-btn">
                <span>🔐</span> Login Admin
            </a>
        </nav>
    </div>
</header>

<script>
    // Status Reservasi Functions
    function openStatusModal() {
        document.getElementById('statusModal').classList.add('active');
        document.getElementById('statusNama').focus();
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        document.getElementById('statusContent').innerHTML = '';
        document.getElementById('statusNama').value = '';
        document.getElementById('statusNomor').value = '';
    }

    async function checkStatus() {
        const nama = document.getElementById('statusNama').value.trim();
        const nomor = document.getElementById('statusNomor').value.trim();
        const content = document.getElementById('statusContent');

        if (!nama || !nomor) {
            content.innerHTML = '<div class="status-empty">⚠️ Silakan isi nama dan nomor telepon</div>';
            return;
        }

        // Show loading
        content.innerHTML = '<div class="status-empty">⏳ Mencari data...</div>';

        try {
            const response = await fetch('check_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'nama=' + encodeURIComponent(nama) + '&nomor=' + encodeURIComponent(nomor)
            });

            const data = await response.json();

            if (data.success && data.reservasi) {
                const res = data.reservasi;
                const statusClass = res.status.toLowerCase();
                const statusIcon = {
                    'menunggu': '⏳',
                    'diproses': '🔄',
                    'selesai': '✅'
                }[statusClass] || '📋';

                content.innerHTML = `
                    <div class="status-result ${statusClass}">
                        <div class="status-result-title">${statusIcon} ${res.status}</div>
                        <div class="status-result-info"><strong>Nama:</strong> ${res.nama}</div>
                        <div class="status-result-info"><strong>Paket:</strong> ${res.paket}</div>
                        <div class="status-result-info"><strong>Tanggal:</strong> ${formatDate(res.tanggal)}</div>
                        ${res.catatan ? '<div class="status-result-info"><strong>Catatan:</strong> ' + res.catatan + '</div>' : ''}
                        <span class="status-badge badge-${statusClass}">${res.status}</span>
                    </div>
                `;
            } else {
                content.innerHTML = '<div class="status-result status-error"><strong>❌ Data tidak ditemukan</strong><br><small>' + (data.message || 'Periksa kembali nama dan nomor telepon Anda') + '</small></div>';
            }
        } catch (error) {
            content.innerHTML = '<div class="status-result status-error"><strong>❌ Terjadi kesalahan</strong><br><small>' + error.message + '</small></div>';
        }
    }

    function formatDate(dateString) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    }

    // Close modal when clicking outside
    document.getElementById('statusModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeStatusModal();
        }
    });

    // Allow search on Enter key
    document.getElementById('statusNomor')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            checkStatus();
        }
    });
</script>

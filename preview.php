<?php
session_start();
include '../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

// Handle DELETE preview
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    
    // Get image name to delete from server
    $get_image = mysqli_query($conn, "SELECT gambar FROM ulan_preview WHERE id = $delete_id");
    $row = mysqli_fetch_assoc($get_image);
    
    if ($row && isset($row['gambar']) && $row['gambar']) {
        $image_path = '../assets/' . $row['gambar'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $delete_query = "DELETE FROM ulan_preview WHERE id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        $success_msg = "Preview berhasil dihapus!";
    } else {
        $error_msg = "Gagal menghapus preview: " . mysqli_error($conn);
    }
}

// Handle ADD/UPDATE preview
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $paket = $_POST['paket'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'] ?? '';
    $urutan = $_POST['urutan'] ?? 1;
    
    // Handle file upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['gambar']['name']);
        $target_path = '../assets/' . $file_name;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
            $gambar = $file_name;
        } else {
            $error_msg = "Gagal upload file gambar";
        }
    }
    
    if ($_POST['action'] == 'add' && $gambar) {
        $insert_query = "INSERT INTO ulan_preview (paket, judul, deskripsi, gambar, urutan) 
                       VALUES ('$paket', '$judul', '$deskripsi', '$gambar', $urutan)";
        
        if (mysqli_query($conn, $insert_query)) {
            $success_msg = "Preview berhasil ditambahkan!";
        } else {
            $error_msg = "Gagal menambah preview: " . mysqli_error($conn);
        }
    } elseif ($_POST['action'] == 'update') {
        $update_id = mysqli_real_escape_string($conn, $_POST['update_id']);
        
        if ($gambar) {
            // Delete old image
            $get_old = mysqli_query($conn, "SELECT gambar FROM ulan_preview WHERE id = $update_id");
            $old_row = mysqli_fetch_assoc($get_old);
            if ($old_row['gambar']) {
                $old_path = '../assets/' . $old_row['gambar'];
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }
            $update_query = "UPDATE ulan_preview SET paket='$paket', judul='$judul', deskripsi='$deskripsi', gambar='$gambar', urutan=$urutan WHERE id=$update_id";
        } else {
            $update_query = "UPDATE ulan_preview SET paket='$paket', judul='$judul', deskripsi='$deskripsi', urutan=$urutan WHERE id=$update_id";
        }
        
        if (mysqli_query($conn, $update_query)) {
            $success_msg = "Preview berhasil diperbarui!";
        } else {
            $error_msg = "Gagal perbarui preview: " . mysqli_error($conn);
        }
    }
}

// Get all preview
$preview_query = mysqli_query($conn, "SELECT * FROM ulan_preview ORDER BY paket, urutan");

// Check if query failed
if (!$preview_query) {
    // Try to create table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS `ulan_preview` (
      `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `paket` varchar(50) NOT NULL,
      `judul` varchar(100) NOT NULL,
      `deskripsi` varchar(255),
      `gambar` varchar(255),
      `urutan` int(11) DEFAULT 1,
      `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if (mysqli_query($conn, $create_table)) {
        $preview_query = mysqli_query($conn, "SELECT * FROM ulan_preview ORDER BY paket, urutan");
    } else {
        $error_msg = "Error creating table: " . mysqli_error($conn);
        $preview_query = false;
    }
}

$packages = ['Basic' => [], 'Standar' => [], 'Elite' => [], 'Pro' => []];

if ($preview_query && mysqli_num_rows($preview_query) > 0) {
    while ($row = mysqli_fetch_assoc($preview_query)) {
        if (isset($packages[$row['paket']])) {
            $packages[$row['paket']][] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Preview - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        * { color: #1a1a1a; }
        .admin-sidebar, .admin-sidebar * { color: white; }
        
        .preview-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 10px 10px 10px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 800;
            color: #5549d9;
            margin-bottom: 30px;
            display: none;
        }

        .add-preview-form {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5549d9;
            box-shadow: 0 0 0 3px rgba(85, 73, 217, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(85, 73, 217, 0.4);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .package-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .package-title {
            font-size: 22px;
            font-weight: 700;
            color: #5549d9;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .preview-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 20px;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 12px;
            align-items: center;
            background: #f9f9f9;
        }

        .preview-image {
            width: 120px;
            height: 90px;
            border-radius: 6px;
            overflow: hidden;
            background: #eee;
        }

        .preview-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-info h4 {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
        }

        .preview-info p {
            font-size: 13px;
            color: #666;
        }

        .preview-actions {
            display: flex;
            gap: 8px;
        }

        .btn-small {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-edit {
            background: #fbbf24;
            color: white;
        }

        .btn-edit:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state p {
            font-size: 14px;
            margin: 10px 0;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideInDown 0.3s ease;
        }

        .modal-header {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 32px;
            height: 32px;
            border: none;
            background: #f0f0f0;
            border-radius: 6px;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: #e0e0e0;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .preview-item {
                grid-template-columns: 80px 1fr;
            }

            .preview-actions {
                grid-column: 1 / -1;
            }
        }

        /* IMAGE CROPPER STYLES */
        .cropper-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background-color: #d5a3f7ff !important;
            background: #f0adfdff !important;
            z-index: 2000;
            align-items: flex-start;
            justify-content: center;
            animation: fadeIn 0.3s ease;
            opacity: 1 !important;
            padding: 20px;
            overflow-y: auto;
            padding-top: 20px;
            margin-top: 5%;
        }

        .cropper-modal.active {
            display: flex;
            background-color: #d0b0dfff !important;
            background: #e7bcebff !important;
            opacity: 1 !important;
        }

        .cropper-container-box {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 1100px;
            width: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.4s ease;
            flex-shrink: 0;
            min-height: 500px;
            max-height: 95vh;
        }

        .cropper-body {
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow-y: auto;
            max-height: calc(100% - 150px);
            padding-right: 10px;
            margin-bottom: 20px;
        }

        .cropper-body::-webkit-scrollbar {
            width: 8px;
        }

        .cropper-body::-webkit-scrollbar-track {
            background: #f0f0f0;
            border-radius: 10px;
        }

        .cropper-body::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .cropper-body::-webkit-scrollbar-thumb:hover {
            background: #999;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cropper-header {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 8px;
            color: #1a1a1a;
            letter-spacing: -0.5px;
        }

        .cropper-subtitle {
            font-size: 15px;
            color: #333;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .cropper-content {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 30px;
            margin-bottom: 0;
            flex-grow: 0;
        }

        .cropper-image-section {
            display: flex;
            flex-direction: column;
        }

        .cropper-image-wrapper {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            background: #f5f5f5;
            margin-bottom: 20px;
            border: 4px solid #333;
            overflow: auto;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .cropper-image-wrapper img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .cropper-info {
            background: linear-gradient(135deg, #e0eeff 0%, #ede5ff 100%);
            padding: 16px;
            border-radius: 10px;
            font-size: 13px;
            color: #0033aa;
            border-left: 6px solid #5549d9;
            font-weight: 700;
            line-height: 1.8;
        }

        .cropper-sidebar {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .aspect-ratio-section h4,
        .cropper-controls h4 {
            font-size: 13px;
            font-weight: 900;
            color: #1a1a1a;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 0;
        }

        .aspect-ratio-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }

        .aspect-btn {
            padding: 12px 14px;
            border: 3px solid #333;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 800;
            transition: all 0.3s ease;
            text-align: center;
            color: #333;
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .aspect-btn.active {
            border-color: #5549d9;
            background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(85, 73, 217, 0.5);
            transform: translateY(-2px);
            font-weight: 900;
        }

        .aspect-btn:hover:not(.active) {
            border-color: #5549d9;
            background: #f0e5ff;
            color: #5549d9;
            transform: translateY(-1px);
            font-weight: 800;
        }

        .cropper-controls {
            border-top: 3px solid #333;
            padding-top: 20px;
        }

        .control-btn {
            width: 100%;
            padding: 12px;
            border: 3px solid #333;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 10px;
            background: white;
            color: #1a1a1a;
        }

        .control-rotate {
            border-color: #f59e0b;
            color: #b45309;
            background: #fffbeb;
        }

        .control-rotate:hover {
            background: #fef3c7;
            border-color: #d97706;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
            font-weight: 900;
        }

        .control-flip {
            border-color: #3b82f6;
            color: #1e40af;
            background: #eff6ff;
        }

        .control-flip:hover {
            background: #dbeafe;
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
            font-weight: 900;
        }

        .control-reset {
            border-color: #dc2626;
            color: #7f1d1d;
            background: #fef2f2;
        }

        .control-reset:hover {
            background: #fee2e2;
            border-color: #b91c1c;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
            font-weight: 900;
        }

        .cropper-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            border-top: 3px solid #333;
            padding-top: 20px;
            padding-bottom: 10px;
            flex-shrink: 0;
            margin-top: 0;
        }

        .btn-crop-confirm {
            background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
            color: white;
            padding: 14px 35px;
            border: none;
            border-radius: 8px;
            font-weight: 900;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(85, 73, 217, 0.4);
        }

        .btn-crop-confirm:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(85, 73, 217, 0.6);
            font-weight: 900;
        }

        .btn-crop-cancel {
            background: #f3f4f6;
            color: #1f2937;
            padding: 14px 35px;
            border: 3px solid #333;
            border-radius: 8px;
            font-weight: 900;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-crop-cancel:hover {
            background: #e5e7eb;
            border-color: #1f2937;
            transform: translateY(-2px);
            font-weight: 900;
        }

        @media (max-width: 768px) {
            .cropper-container-box {
                padding: 20px;
                border-radius: 12px;
            }

            .cropper-header {
                font-size: 24px;
            }

            .cropper-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .cropper-image-wrapper {
                height: 350px;
            }

            .cropper-sidebar {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .aspect-ratio-buttons {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .aspect-btn {
                flex: 1;
                min-width: 70px;
            }

            .control-btn {
                width: 48%;
                display: inline-block;
            }
        }
    </style>

</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar-admin.php'; ?>
        
        <div class="admin-content">
            <!-- TOP BAR -->
            <div class="admin-topbar" style="background: white; padding: 20px 40px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <div>
                    <h1 style="font-size: 24px; font-weight: 800; color: #333; margin: 0;">📸 Kelola Preview Server</h1>
                    <p style="font-size: 13px; color: #999; margin: 5px 0 0 0;">Manage dan ubah preview untuk setiap paket layanan</p>
                </div>
                <a href="dashboard.php" style="background: #f0f0f0; color: #333; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.2s; border: none; cursor: pointer;">← Kembali ke Dashboard</a>
            </div>

            <div class="preview-container">

                <?php if (isset($success_msg)): ?>
                    <div class="alert alert-success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error_msg)): ?>
                    <div class="alert alert-error"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <!-- FORM TAMBAH PREVIEW -->
                <div class="add-preview-form">
                    <h3 style="margin-bottom: 20px; color: #333;">➕ Tambah Preview Baru</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>📦 Pilih Paket</label>
                                <select name="paket" required>
                                    <option value="">-- Pilih Paket --</option>
                                    <option value="Basic">📦 Paket Basic</option>
                                    <option value="Standar">⭐ Paket Standar</option>
                                    <option value="Elite">🎨 Paket Elite</option>
                                    <option value="Pro">💎 Paket Pro</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>📝 Judul Preview</label>
                                <input type="text" name="judul" placeholder="Contoh: Basic Setup 1" required>
                            </div>

                            <div class="form-group">
                                <label>🔢 Urutan</label>
                                <input type="number" name="urutan" value="1" min="1">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>📄 Deskripsi (Opsional)</label>
                            <textarea name="deskripsi" placeholder="Masukkan deskripsi preview ini"></textarea>
                        </div>

                        <div class="form-group">
                            <label>🖼️ Upload Gambar</label>
                            <input type="file" id="imageInput" name="gambar" accept="image/*" required>
                            <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, PNG, GIF (Max 5MB)</small>
                        </div>

                        <button type="submit" class="btn-submit">✅ Tambah Preview</button>
                    </form>
                </div>

                <!-- DAFTAR PREVIEW PER PAKET -->
                <?php foreach ($packages as $package_name => $items): ?>
                    <div class="package-section">
                        <h2 class="package-title">
                            <?php 
                                $icons = [
                                    'Basic' => '📦',
                                    'Standar' => '⭐',
                                    'Elite' => '🎨',
                                    'Pro' => '💎'
                                ];
                                echo ($icons[$package_name] ?? '') . ' Paket ' . $package_name;
                            ?>
                        </h2>

                        <?php if (count($items) > 0): ?>
                            <?php foreach ($items as $item): ?>
                                <div class="preview-item">
                                    <div class="preview-image">
                                        <img src="../assets/<?php echo $item['gambar']; ?>" alt="<?php echo $item['judul']; ?>">
                                    </div>
                                    
                                    <div class="preview-info">
                                        <h4><?php echo $item['judul']; ?></h4>
                                        <p>Urutan: <strong>#<?php echo $item['urutan']; ?></strong></p>
                                        <?php if ($item['deskripsi']): ?>
                                            <p><?php echo substr($item['deskripsi'], 0, 50); ?>...</p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="preview-actions">
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="delete_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn-small btn-delete" onclick="return confirm('Yakin hapus preview ini?')">🗑️ Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>📭 Belum ada preview untuk paket ini</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- EDIT PREVIEW MODAL -->
    <!-- Fitur Edit Preview berada di sini! -->
    <!-- Fitur ini memungkinkan admin untuk edit detail preview yang sudah ada tanpa harus delete & tambah ulang -->
    <div id="editModal" class="cropper-modal">
        <div class="cropper-container-box">
            <div class="cropper-header">✏️ Edit Preview Server</div>
            <div class="cropper-subtitle">Ubah detail atau gambar preview yang sudah ada</div>

            <form method="POST" enctype="multipart/form-data" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="update_id" id="editId">

                <div class="form-row" style="margin-bottom: 20px;">
                    <div class="form-group">
                        <label>📦 Paket</label>
                        <select name="paket" id="editPaket" required>
                            <option value="Basic">📦 Paket Basic</option>
                            <option value="Standar">⭐ Paket Standar</option>
                            <option value="Elite">🎨 Paket Elite</option>
                            <option value="Pro">💎 Paket Pro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>📝 Judul Preview</label>
                        <input type="text" name="judul" id="editJudul" required>
                    </div>

                    <div class="form-group">
                        <label>🔢 Urutan</label>
                        <input type="number" name="urutan" id="editUrutan" value="1" min="1">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>📄 Deskripsi</label>
                    <textarea name="deskripsi" id="editDeskripsi" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: inherit; resize: vertical; min-height: 80px;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>🖼️ Gambar Baru (Opsional)</label>
                    <input type="file" id="editImageInput" name="gambar" accept="image/*">
                    <small style="color: #666; display: block; margin-top: 5px;">Kosongkan jika tidak ingin ubah gambar</small>
                </div>

                <div style="background: #f0f7ff; padding: 12px 15px; border-radius: 8px; border-left: 4px solid #0066cc; font-size: 12px; color: #0066cc; margin-bottom: 20px;">
                    💡 Jika upload gambar baru, akan muncul tool cropper seperti saat tambah preview
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="btn-crop-cancel" onclick="closeEditModal()">❌ Batal</button>
                    <button type="submit" class="btn-crop-confirm">✅ Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- IMAGE CROPPER MODAL -->
    <div id="cropperModal" class="cropper-modal">
        <div class="cropper-container-box">
            <div class="cropper-header">✂️ Sesuaikan Gambar</div>
            <div class="cropper-subtitle">Pilih area yang ingin ditampilkan, lalu klik "Sesuaikan"</div>

            <div class="cropper-body">
                <div class="cropper-content">
                    <!-- Main Cropper Area -->
                    <div class="cropper-image-section">
                        <div class="cropper-image-wrapper">
                            <img id="cropperImage" src="" alt="Crop Image">
                        </div>
                        <div class="cropper-info">
                            💡 Tips: Drag untuk pindahkan, drag corner untuk resize, dan ubah rasio di sebelah kanan
                        </div>
                    </div>

                    <!-- Sidebar Controls -->
                    <div class="cropper-sidebar">
                        <!-- Aspect Ratio -->
                        <div class="aspect-ratio-section">
                            <h4>📐 Rasio Gambar</h4>
                            <div class="aspect-ratio-buttons">
                                <button type="button" class="aspect-btn active" data-aspect="4/3">4:3</button>
                                <button type="button" class="aspect-btn" data-aspect="16/9">16:9</button>
                                <button type="button" class="aspect-btn" data-aspect="1/1">1:1</button>
                                <button type="button" class="aspect-btn" data-aspect="NaN">Free</button>
                            </div>
                        </div>

                        <!-- Controls -->
                        <div class="cropper-controls">
                            <h4>🎨 Kontrol</h4>
                            <button type="button" class="control-btn control-rotate" onclick="rotateCropper(90)">↻ Putar +90°</button>
                            <button type="button" class="control-btn control-flip" onclick="flipCropperX()">↔️ Flip Horizontal</button>
                            <button type="button" class="control-btn control-reset" onclick="resetCropper()">↺ Reset</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions (Always Visible) -->
            <div class="cropper-actions">
                <button type="button" class="btn-crop-cancel" onclick="closeCropper()">❌ Batal</button>
                <button type="button" class="btn-crop-confirm" onclick="confirmCrop()">✅ Sesuaikan Gambar</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">

    <script>
        let cropper = null;
        let currentAspectRatio = 4 / 3;

        document.addEventListener('DOMContentLoaded', function() {
            // Handle image input
            const imageInput = document.getElementById('imageInput');
            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            const img = document.getElementById('cropperImage');
                            img.src = event.target.result;
                            
                            // Destroy old cropper if exists
                            if (cropper) {
                                cropper.destroy();
                            }
                            
                            // Create new cropper with better options
                            cropper = new Cropper(img, {
                                aspectRatio: currentAspectRatio,
                                viewMode: 1,
                                autoCropArea: 0.9,
                                responsive: true,
                                restore: true,
                                guides: true,
                                center: true,
                                highlight: true,
                                cropBoxMovable: true,
                                cropBoxResizable: true,
                                toggleDragModeOnDblclick: true,
                                minCanvasWidth: 300,
                                minCanvasHeight: 200,
                                minCropBoxWidth: 150,
                                minCropBoxHeight: 100,
                                background: true,
                                modal: true,
                            });
                            
                            // Show cropper modal dengan smooth
                            const modal = document.getElementById('cropperModal');
                            modal.classList.add('active');
                            document.body.style.overflow = 'hidden';
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Handle aspect ratio buttons
            document.querySelectorAll('.aspect-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.querySelectorAll('.aspect-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    const ratio = this.getAttribute('data-aspect');
                    currentAspectRatio = ratio === 'NaN' ? NaN : parseFloat(ratio);
                    
                    if (cropper) {
                        // Destroy dan recreate cropper agar aspect ratio benar-benar lock
                        const imgElement = document.getElementById('cropperImage');
                        cropper.destroy();
                        
                        cropper = new Cropper(imgElement, {
                            aspectRatio: currentAspectRatio,
                            viewMode: 1,
                            autoCropArea: 0.9,
                            responsive: true,
                            restore: true,
                            guides: true,
                            center: true,
                            highlight: true,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: true,
                            minCanvasWidth: 300,
                            minCanvasHeight: 200,
                            minCropBoxWidth: 150,
                            minCropBoxHeight: 100,
                            background: true,
                            modal: true,
                        });
                    }
                });
            });

            // Close modal when clicking outside
            const cropperModal = document.getElementById('cropperModal');
            if (cropperModal) {
                cropperModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeCropper();
                    }
                });
            }

            // Edit image input handler
            const editImageInput = document.getElementById('editImageInput');
            if (editImageInput) {
                editImageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            const img = document.getElementById('cropperImage');
                            img.src = event.target.result;
                            
                            // Destroy old cropper if exists
                            if (cropper) {
                                cropper.destroy();
                            }
                            
                            // Create new cropper
                            cropper = new Cropper(img, {
                                aspectRatio: currentAspectRatio,
                                viewMode: 1,
                                autoCropArea: 0.9,
                                responsive: true,
                                restore: true,
                                guides: true,
                                center: true,
                                highlight: true,
                                cropBoxMovable: true,
                                cropBoxResizable: true,
                                toggleDragModeOnDblclick: true,
                                minCanvasWidth: 300,
                                minCanvasHeight: 200,
                                minCropBoxWidth: 150,
                                minCropBoxHeight: 100,
                                background: true,
                                modal: true,
                            });
                            
                            // Tutup modal edit dan buka cropper
                            const editModal = document.getElementById('editModal');
                            if (editModal) editModal.classList.remove('active');
                            const cropperModalEl = document.getElementById('cropperModal');
                            if (cropperModalEl) cropperModalEl.classList.add('active');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Close edit modal when clicking outside
            const editModal = document.getElementById('editModal');
            if (editModal) {
                editModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeEditModal();
                    }
                });
            }
        }); // Close DOMContentLoaded

        // Rotate function
        function rotateCropper(degree) {
            if (cropper) {
                cropper.rotate(degree);
            }
        }

        // Flip horizontal function
        function flipCropperX() {
            if (cropper) {
                const scaleX = cropper.getData().scaleX || 1;
                cropper.scaleX(-scaleX);
            }
        }

        // Reset function
        function resetCropper() {
            if (cropper) {
                cropper.reset();
            }
        }

        // Confirm crop
        function confirmCrop() {
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({
                    maxWidth: 800,
                    maxHeight: 600,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });
                
                // Convert canvas to blob and create new file
                canvas.toBlob((blob) => {
                    const file = new File([blob], 'cropped-image.png', { type: 'image/png' });
                    
                    // Create DataTransfer to set file input
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    
                    // Check if edit modal is open (edit mode)
                    const editModal = document.getElementById('editModal');
                    const isEditMode = editModal && editModal.classList.contains('active');
                    
                    if (isEditMode) {
                        // Edit mode - set file ke editImageInput
                        document.getElementById('editImageInput').files = dataTransfer.files;
                        console.log('✅ Gambar di-set untuk edit mode');
                    } else {
                        // Add mode - set file ke imageInput
                        document.getElementById('imageInput').files = dataTransfer.files;
                        console.log('✅ Gambar di-set untuk add mode');
                    }
                    
                    closeCropper();
                    
                    // Buka kembali modal edit jika edit mode
                    if (isEditMode) {
                        editModal.classList.add('active');
                        console.log('✅ Modal edit di-buka kembali');
                    }
                    
                    // Show success message
                    const inputElement = isEditMode ? document.getElementById('editImageInput') : document.getElementById('imageInput');
                    if (inputElement && inputElement.parentElement) {
                        inputElement.parentElement.style.borderColor = '#10b981';
                        inputElement.parentElement.style.backgroundColor = '#f0fdf4';
                        
                        setTimeout(() => {
                            inputElement.parentElement.style.borderColor = '#ddd';
                            inputElement.parentElement.style.backgroundColor = 'white';
                        }, 2000);
                    }
                });
            }
        }

        // Close cropper
        function closeCropper() {
            document.getElementById('cropperModal').classList.remove('active');
            document.body.style.overflow = 'auto';
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCropper();
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        function editPreview(id) {
            alert('Fitur edit akan segera tersedia. Untuk sekarang, silahkan delete dan tambah kembali.');
        }

        // ============ FITUR EDIT PREVIEW ============
        // Fungsi ini membuka modal edit untuk mengubah preview yang sudah ada
        function openEditPreview(item) {
            console.log('🔧 Edit Preview - Item data:', item);
            
            if (!item || !item.id) {
                console.error('❌ Error: Item data tidak valid');
                alert('Error: Data preview tidak valid');
                return;
            }
            
            // Set nilai ke form edit
            document.getElementById('editId').value = item.id || '';
            document.getElementById('editPaket').value = item.paket || '';
            document.getElementById('editJudul').value = item.judul || '';
            document.getElementById('editDeskripsi').value = item.deskripsi || '';
            document.getElementById('editUrutan').value = item.urutan || 1;
            
            // Clear file input
            document.getElementById('editImageInput').value = '';

            // Buka modal
            const modal = document.getElementById('editModal');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
                console.log('✅ Modal edit berhasil dibuka');
            } else {
                console.error('❌ Error: Modal tidak ditemukan');
                alert('Error: Modal tidak ditemukan!');
            }
        }

        // Close edit modal
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
            document.body.style.overflow = 'auto';
            document.getElementById('editForm').reset();
        }

        // Handle edit image input (untuk trigger cropper jika ada gambar baru)
        document.getElementById('editImageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.getElementById('cropperImage');
                    img.src = event.target.result;
                    
                    // Destroy old cropper if exists
                    if (cropper) {
                        cropper.destroy();
                    }
                    
                    // Create new cropper
                    cropper = new Cropper(img, {
                        aspectRatio: currentAspectRatio,
                        viewMode: 1,
                        autoCropArea: 0.9,
                        responsive: true,
                        restore: true,
                        guides: true,
                        center: true,
                        highlight: true,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: true,
                        minCanvasWidth: 300,
                        minCanvasHeight: 200,
                        minCropBoxWidth: 150,
                        minCropBoxHeight: 100,
                        background: true,
                        modal: true,
                    });
                    
                    // Tutup modal edit dan buka cropper
                    document.getElementById('editModal').classList.remove('active');
                    document.getElementById('cropperModal').classList.add('active');
                };
                reader.readAsDataURL(file);
            }
        });

        // Close edit modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditModal();
            }
        });
        }); // Close DOMContentLoaded
    </script>
</body>
</html>

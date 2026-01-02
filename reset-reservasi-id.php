<?php
// File untuk reset AUTO_INCREMENT reservasi ke 1
// Jalankan file ini SEKALI saja untuk reset ID dari 1

session_start();
include '../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "Akses ditolak. Anda harus login sebagai admin.";
    exit;
}

if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    // Hapus semua data di table (opsional, jika user belum hapus)
    // $delete_all = "TRUNCATE TABLE ulan_reservasi";
    // mysqli_query($conn, $delete_all);
    
    // Reset AUTO_INCREMENT ke 1
    $reset_query = "ALTER TABLE ulan_reservasi AUTO_INCREMENT = 1";
    
    if (mysqli_query($conn, $reset_query)) {
        echo "<style>
            body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
            .success { background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; border: 1px solid #c3e6cb; margin-bottom: 20px; }
            .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; border: 1px solid #ffeaa7; margin-bottom: 20px; }
            a { color: #5549d9; text-decoration: none; font-weight: bold; }
            a:hover { text-decoration: underline; }
        </style>";
        
        echo "<div class='success'>";
        echo "<h2>✅ Berhasil!</h2>";
        echo "<p><strong>AUTO_INCREMENT table ulan_reservasi sudah direset ke 1.</strong></p>";
        echo "<p>Reservasi berikutnya akan dimulai dari ID: <strong style='color: #155724; font-size: 18px;'>1</strong></p>";
        echo "</div>";
        
        echo "<div class='warning'>";
        echo "<p>💡 <strong>Catatan:</strong> Jika masih ada data lama di table, silahkan hapus manual dari admin panel, atau hubungi developer.</p>";
        echo "</div>";
        
        echo "<p><a href='reservasi.php'>← Kembali ke Daftar Reservasi</a></p>";
    } else {
        echo "<h2 style='color: red;'>❌ Error!</h2>";
        echo "<p>" . mysqli_error($conn) . "</p>";
        echo "<a href='reservasi.php' style='color: #5549d9; text-decoration: none; font-weight: bold;'>← Kembali ke Daftar Reservasi</a>";
    }
} else {
    // Tampilkan confirmation
    echo "<style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin-bottom: 20px; }
        .danger { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; border-left: 4px solid #dc3545; margin-bottom: 20px; }
        .btn-group { margin-top: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
    </style>";
    
    echo "<div class='container'>";
    echo "<h2>⚠️ Reset AUTO_INCREMENT Reservasi</h2>";
    
    echo "<div class='danger'>";
    echo "<p style='margin: 0; font-weight: bold;'>🔴 PENTING!</p>";
    echo "<p style='margin: 10px 0 0 0;'>Pastikan Anda sudah menghapus SEMUA reservasi lama sebelum reset ID.</p>";
    echo "</div>";
    
    echo "<div class='warning'>";
    echo "<p style='margin: 0;'>Anda yakin ingin reset ID reservasi mulai dari <strong style='color: #c0392b; font-size: 18px;'>1</strong>?</p>";
    echo "</div>";
    
    echo "<div class='btn-group'>";
    echo "<a href='reset-reservasi-id.php?confirm=yes' class='btn btn-danger'>🔴 Ya, Reset Sekarang</a>";
    echo "<a href='reservasi.php' class='btn btn-secondary'>❌ Batal</a>";
    echo "</div>";
    echo "</div>";
}
?>

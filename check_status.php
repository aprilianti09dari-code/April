<?php
header('Content-Type: application/json');
include 'config/koneksi.php';

// Ambil nama dan nomor dari POST
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$nomor = isset($_POST['nomor']) ? trim($_POST['nomor']) : '';

if (empty($nama) || empty($nomor)) {
    echo json_encode([
        'success' => false,
        'message' => 'Nama dan nomor telepon harus diisi'
    ]);
    exit;
}

// Normalize nomor WA
function normalize_wa($wa) {
    // Remove spaces, dashes, dan plus sign
    $wa = str_replace([' ', '-', '+'], '', $wa);
    return $wa;
}

$nomor_normalized = normalize_wa($nomor);

// Query ke database dengan nama dan nomor
$query = "SELECT id, nama, paket, status, tanggal, catatan 
          FROM ulan_reservasi 
          WHERE LOWER(nama) LIKE ?
          AND REPLACE(REPLACE(REPLACE(wa, ' ', ''), '-', ''), '+', '') LIKE ?
          ORDER BY tanggal DESC
          LIMIT 1";

$stmt = mysqli_prepare($conn, $query);

// Tambah % untuk LIKE search
$nama_search = '%' . strtolower($nama) . '%';
$nomor_search = '%' . $nomor_normalized . '%';

mysqli_stmt_bind_param($stmt, "ss", $nama_search, $nomor_search);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    // Format status
    $status_display = $row['status'];
    if ($row['status'] === 'Menunggu') {
        $status_display = 'Menunggu';
    } elseif ($row['status'] === 'Diproses') {
        $status_display = 'Diproses';
    } elseif ($row['status'] === 'Selesai') {
        $status_display = 'Selesai';
    }
    
    echo json_encode([
        'success' => true,
        'reservasi' => [
            'id' => $row['id'],
            'nama' => $row['nama'],
            'paket' => $row['paket'],
            'status' => $status_display,
            'tanggal' => date('d/m/Y', strtotime($row['tanggal'])),
            'catatan' => $row['catatan'] ?? ''
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Data tidak ditemukan. Periksa kembali nama dan nomor telepon Anda.'
    ]);
}
?>

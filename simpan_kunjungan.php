<?php
// File: simpan_kunjungan.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'koneksi.php';

// Hanya menerima method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan']);
    exit;
}

// Ambil data dari request body (JSON)
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
    exit;
}

// Escape data untuk keamanan
$jenis_pengaju = $conn->real_escape_string($input['jenisPengaju']);
$instansi = $conn->real_escape_string($input['instansi']);
$nama_lengkap = $conn->real_escape_string($input['namaLengkap']);
$nim_npm = $conn->real_escape_string($input['nimNpm']);
$program_studi = $conn->real_escape_string($input['programStudi']);
$fakultas = $conn->real_escape_string($input['fakultas'] ?? '');
$whatsapp = $conn->real_escape_string($input['whatsapp']);
$tanggal_kunjungan = $conn->real_escape_string($input['tanggalKunjungan']);
$tujuan = $conn->real_escape_string($input['tujuan']);
$petugas = $conn->real_escape_string($input['petugas'] ?? '');

// Mulai transaksi
$conn->begin_transaction();

try {
    // 1. Simpan ke tabel kunjungan
    $sql_kunjungan = "INSERT INTO kunjungan (jenis_pengaju, instansi, nama_lengkap, nim_npm, program_studi, fakultas, whatsapp, tanggal_kunjungan, tujuan, petugas) 
                      VALUES ('$jenis_pengaju', '$instansi', '$nama_lengkap', '$nim_npm', '$program_studi', '$fakultas', '$whatsapp', '$tanggal_kunjungan', '$tujuan', '$petugas')";
    
    if (!$conn->query($sql_kunjungan)) {
        throw new Exception("Gagal menyimpan kunjungan: " . $conn->error);
    }
    
    // 2. Cek apakah mahasiswa sudah ada di tabel mahasiswa
    $sql_cek = "SELECT * FROM mahasiswa WHERE nim = '$nim_npm'";
    $result = $conn->query($sql_cek);
    
    if ($result->num_rows > 0) {
        // Update data mahasiswa yang sudah ada
        $sql_update = "UPDATE mahasiswa SET 
                       nama_lengkap = '$nama_lengkap',
                       instansi = '$instansi',
                       program_studi = '$program_studi',
                       fakultas = '$fakultas',
                       whatsapp = '$whatsapp',
                       total_kunjungan = total_kunjungan + 1
                       WHERE nim = '$nim_npm'";
        
        if (!$conn->query($sql_update)) {
            throw new Exception("Gagal update mahasiswa: " . $conn->error);
        }
    } else {
        // Tambah mahasiswa baru
        $sql_mahasiswa = "INSERT INTO mahasiswa (nim, nama_lengkap, instansi, program_studi, fakultas, whatsapp, jenis_pengaju, pertama_kali, total_kunjungan) 
                          VALUES ('$nim_npm', '$nama_lengkap', '$instansi', '$program_studi', '$fakultas', '$whatsapp', '$jenis_pengaju', '$tanggal_kunjungan', 1)";
        
        if (!$conn->query($sql_mahasiswa)) {
            throw new Exception("Gagal menyimpan mahasiswa: " . $conn->error);
        }
    }
    
    // 3. Simpan riwayat kunjungan
    $sql_riwayat = "INSERT INTO riwayat_kunjungan (nim, tanggal, tujuan, petugas) 
                    VALUES ('$nim_npm', '$tanggal_kunjungan', '$tujuan', '$petugas')";
    
    if (!$conn->query($sql_riwayat)) {
        throw new Exception("Gagal menyimpan riwayat: " . $conn->error);
    }
    
    // Commit transaksi
    $conn->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Data berhasil disimpan',
        'data' => $input
    ]);
    
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>
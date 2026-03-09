<?php
// File: get_data.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'koneksi.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'kunjungan':
        // Ambil semua data kunjungan
        $sql = "SELECT * FROM kunjungan ORDER BY tanggal_kunjungan DESC";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;
        
    case 'mahasiswa':
        // Ambil semua data mahasiswa
        $sql = "SELECT * FROM mahasiswa ORDER BY total_kunjungan DESC";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;
        
    case 'riwayat':
        // Ambil riwayat kunjungan mahasiswa berdasarkan NIM
        $nim = $_GET['nim'] ?? '';
        if ($nim) {
            $nim = $conn->real_escape_string($nim);
            $sql = "SELECT * FROM riwayat_kunjungan WHERE nim = '$nim' ORDER BY tanggal DESC";
            $result = $conn->query($sql);
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            echo json_encode($data);
        } else {
            echo json_encode([]);
        }
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
}
?>
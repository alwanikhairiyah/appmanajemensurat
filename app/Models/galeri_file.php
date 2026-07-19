<?php
session_start();
if (empty($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Anda harus login terlebih dahulu!']);
    exit;
}

require_once 'config.php'; // koneksi db

header('Content-Type: application/json');

$dari = $_POST['dari'] ?? null;
$sampai = $_POST['sampai'] ?? null;

if (!$dari || !$sampai) {
    echo json_encode(['error' => 'Parameter tanggal tidak lengkap']);
    exit;
}

$query = $config->prepare("SELECT id_surat, tgl_diterima, file FROM tbl_surat_masuk WHERE tgl_diterima BETWEEN ? AND ? ORDER BY id_surat DESC LIMIT 50");
$query->bind_param('ss', $dari, $sampai);
$query->execute();
$result = $query->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    // Bangun URL file, sesuaikan pathnya
    $fileUrl = '';
    if (!empty($row['file'])) {
        $ext = strtolower(pathinfo($row['file'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $fileUrl = "upload/surat_masuk/" . $row['file'];
        } else if (in_array($ext, ['doc', 'docx'])) {
            $fileUrl = "asset/img/word.png"; // icon Word
        } else {
            $fileUrl = "asset/img/pdf.png"; // icon PDF
        }
    }
    $data[] = [
        'id_surat' => $row['id_surat'],
        'tgl_diterima' => $row['tgl_diterima'],
        'file_url' => $fileUrl,
        'file_name' => $row['file'],
    ];
}

echo json_encode($data);

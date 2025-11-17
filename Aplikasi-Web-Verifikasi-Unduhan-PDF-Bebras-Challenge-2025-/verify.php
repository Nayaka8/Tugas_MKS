<?php
if (!isset($_POST['pdf_file'], $_POST['code_input'])) {
    die("Akses tidak valid.");
}

$pdf = $_POST['pdf_file'];
$input_code = $_POST['code_input'];
$pendamping_name = $_POST['pendamping_name'];

$data = json_decode(file_get_contents(__DIR__ . "/../data_sekolah.json"), true);


$expected_code = null;

// Cari kode verifikasi berdasarkan pendamping dan PDF
foreach ($data as $item) {
    if ($item['pdf_file'] === $pdf) {
        foreach ($item['pendamping'] as $idx => $nama) {
            if ($nama === $pendamping_name) {
                $expected_code = $item['verification_codes'][$idx];
            }
        }
    }
}

if ($expected_code === null) {
    die("Pendamping tidak ditemukan.");
}

if ($expected_code !== $input_code) {
    die("Kode verifikasi salah.");
}

// File PDF
$file_path = __DIR__ . "/../pdf_files/" . $pdf;


if (!file_exists($file_path)) {
    die("File PDF tidak ditemukan.");
}

// Header untuk download
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"" . basename($pdf) . "\"");
header("Content-Length: " . filesize($file_path));

readfile($file_path);
exit;
?>

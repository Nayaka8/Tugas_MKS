<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta Bebras Challenge 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Daftar Peserta Bebras Challenge 2025</h1>


<div class="school-list">
<?php
// Baca file JSON
// Muhammad Nayaka Putra
$json_file = __DIR__ . '/../data_sekolah.json';

$json_data = file_get_contents($json_file);
if ($json_data === false) {
    die("Error: Tidak dapat membaca file $json_file.");
}
$data = json_decode($json_data, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Error: Format JSON tidak valid di $json_file. " . json_last_error_msg());
}

// Kelompokkan data per sekolah
$grouped_data = [];
foreach ($data as $item) {
    $school_name = $item['sekolah'];

    if (!isset($grouped_data[$school_name])) {
        $grouped_data[$school_name] = [
            'pdf_file' => $item['pdf_file'],
            'pendamping_list' => []
        ];
    }

    foreach ($item['pendamping'] as $idx => $pendamping_nama) {
        $grouped_data[$school_name]['pendamping_list'][] = [
            'name' => $pendamping_nama,
            'index' => $idx, 
            'pdf_file' => $item['pdf_file']
        ];
    }
}

ksort($grouped_data);

foreach ($grouped_data as $school_name => $school_info) {
    $sekolah_nama = htmlspecialchars($school_name);
    $pendamping_list = $school_info['pendamping_list'];

    echo "<div class='school-item'>";
    echo "<h3>$sekolah_nama</h3>";
    echo "<ul class='pendamping-list'>";

    foreach ($pendamping_list as $pendamping) {
        $pendamping_nama = htmlspecialchars($pendamping['name']);
        $pdf_file = $pendamping['pdf_file'];
        $pendamping_index = $pendamping['index'];

        echo "<li>";
        echo "<strong>Pendamping:</strong> $pendamping_nama ";
        echo "<button class='download-btn' onclick='openModal(\"$pdf_file\", \"$pendamping_nama\")'>Download PDF</button>";
        echo "</li>";
    }

    echo "</ul>";
    echo "</div>";
}
?>
</div>

<!-- Modal -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Verifikasi Unduhan</h3>
        <p id="modal-pendamping-name"></p>
        <p>Masukkan 4 digit terakhir nomor telepon pendamping untuk mengunduh PDF.</p>

        <form method="POST" action="verify.php">
            <input type="hidden" id="pdfHidden" name="pdf_file">
            <input type="hidden" id="pendampingHidden" name="pendamping_name">

            <label for="verificationCode">Kode Verifikasi (4 Digit):</label>
            <input type="text" id="verificationCode" name="code_input" maxlength="4" required>

            <button type="submit">Verifikasi dan Unduh</button>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById("myModal");

    function openModal(pdfFile, pendampingName) {
        document.getElementById("pdfHidden").value = pdfFile;
        document.getElementById("pendampingHidden").value = pendampingName;
        document.getElementById("modal-pendamping-name").textContent = "Pendamping: " + pendampingName;

        modal.style.display = "block";
    }

    function closeModal() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target === modal) {
            closeModal();
        }
    }
</script>

</body>
</html>

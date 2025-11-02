<?php
include_once "includes/db_connect.php";
include_once "includes/functions.php";

if (isset($_POST['hitung'])) {
    $nama  = trim($_POST['nama']);
    $absen = (float) $_POST['absen'];
    $tugas = (float) $_POST['tugas'];
    $uts   = (float) $_POST['uts'];
    $uas   = (float) $_POST['uas'];

    if (empty($nama)) tampilError("Nama tidak boleh kosong!");
    foreach ([$absen, $tugas, $uts, $uas] as $n) {
        if ($n < 0 || $n > 100) tampilError("Nilai harus antara 0 dan 100!");
    }

    $nilaiAkhir = hitungNilaiAkhir($absen, $tugas, $uts, $uas);
    $status = ($nilaiAkhir >= 60) ? "LULUS" : "TIDAK LULUS";

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO nilai_mahasiswa (nama, absen, tugas, uts, uas, nilai_akhir, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sddddds", $nama, $absen, $tugas, $uts, $uas, $nilaiAkhir, $status);
    $stmt->execute();
    $stmt->close();
}
include_once "includes/header.php";
?>
<div class="max-w-md mx-auto bg-white shadow-lg rounded-2xl p-6">
  <h1 class="text-2xl font-bold text-center text-blue-600 mb-4">Hasil Nilai</h1>
  <div class="space-y-2">
    <p><strong>Nama:</strong> <?= htmlspecialchars($nama); ?></p>
    <p><strong>Nilai Akhir:</strong> <?= number_format($nilaiAkhir, 2); ?></p>
    <p class="font-bold <?= ($status === 'LULUS') ? 'text-green-600' : 'text-red-600'; ?>">
      Anda <?= $status; ?>
    </p>
  </div>
  <div class="flex justify-between mt-6">
    <a href="index.php" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">← Kembali</a>
    <a href="lihat.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Lihat Data</a>
  </div>
</div>
<?php include_once "includes/footer.php"; ?>

<?php
include_once "includes/db_connect.php";
include_once "includes/functions.php";
include_once "includes/header.php";

if (!isset($_GET['id'])) tampilError("ID tidak ditemukan.");

$id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM nilai_mahasiswa WHERE id=$id");
if ($result->num_rows == 0) tampilError("Data tidak ditemukan.");
$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
  $nama  = trim($_POST['nama']);
  $absen = $_POST['absen'];
  $tugas = $_POST['tugas'];
  $uts   = $_POST['uts'];
  $uas   = $_POST['uas'];

  $nilaiAkhir = hitungNilaiAkhir($absen, $tugas, $uts, $uas);
  $status = ($nilaiAkhir >= 60) ? "LULUS" : "TIDAK LULUS";

  $stmt = $conn->prepare("UPDATE nilai_mahasiswa 
                          SET nama=?, absen=?, tugas=?, uts=?, uas=?, nilai_akhir=?, status=? 
                          WHERE id=?");
  $stmt->bind_param("sdddddsi", $nama, $absen, $tugas, $uts, $uas, $nilaiAkhir, $status, $id);
  $stmt->execute();
  $stmt->close();
  header("Location: lihat.php?update=success");
}
?>

<section class="py-16 px-6 bg-gray-50">
  <div class="max-w-3xl mx-auto bg-white border border-gray-200 shadow-lg rounded-2xl p-10">
    <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">
      Edit Data Nilai
    </h1>

    <form method="POST" class="space-y-6">
      <div>
        <label class="block font-semibold text-gray-700 mb-2">Nama Mahasiswa:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-2">Nilai Absen:</label>
          <input type="number" name="absen" value="<?= $data['absen']; ?>" min="0" max="100"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800">
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-2">Nilai Tugas:</label>
          <input type="number" name="tugas" value="<?= $data['tugas']; ?>" min="0" max="100"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800">
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-2">Nilai UTS:</label>
          <input type="number" name="uts" value="<?= $data['uts']; ?>" min="0" max="100"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800">
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-2">Nilai UAS:</label>
          <input type="number" name="uas" value="<?= $data['uas']; ?>" min="0" max="100"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800">
        </div>
      </div>

      <div class="pt-6 flex justify-between items-center">
        <a href="lihat.php"
           class="inline-block px-5 py-2.5 border border-gray-400 rounded-lg text-gray-700 hover:bg-gray-100 transition">
           ← Kembali
        </a>

        <button type="submit" name="update"
          class="px-6 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</section>

<?php include_once "includes/footer.php"; ?>

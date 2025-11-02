<?php include_once "includes/header.php"; ?>

<!-- 🔹 Section Utama -->
<section class="flex justify-center items-center py-16 px-4 bg-gray-50 min-h-[85vh]">
  <div class="w-full max-w-3xl bg-white border border-gray-200 rounded-2xl shadow-lg p-10">
    <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">
      Form Input Nilai
    </h2>

    <form action="hasil.php" method="POST" class="space-y-6">
      <div>
        <label class="block font-semibold text-gray-700 mb-2">Nama Mahasiswa:</label>
        <input type="text" name="nama"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
          placeholder="Masukkan nama lengkap" required>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-2">Nilai Absen:</label>
        <input type="number" name="absen" min="0" max="100"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
          placeholder="0 - 100" required>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-2">Nilai Tugas:</label>
        <input type="number" name="tugas" min="0" max="100"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
          placeholder="0 - 100" required>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-2">Nilai UTS:</label>
        <input type="number" name="uts" min="0" max="100"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
          placeholder="0 - 100" required>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-2">Nilai UAS:</label>
        <input type="number" name="uas" min="0" max="100"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
          placeholder="0 - 100" required>
      </div>

      <div class="pt-4">
        <button type="submit" name="hitung"
          class="w-full py-3 rounded-lg bg-gray-900 text-white font-semibold text-lg shadow-md hover:bg-gray-800 transition">
          Simpan & Hitung Nilai
        </button>
      </div>
    </form>
  </div>
</section>

<?php include_once "includes/footer.php"; ?>

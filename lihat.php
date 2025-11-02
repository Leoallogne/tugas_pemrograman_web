<?php
include_once "includes/db_connect.php";
include_once "includes/header.php";

$result = $conn->query("SELECT * FROM nilai_mahasiswa ORDER BY id DESC");
?>

<section class="py-16 px-6">
  <div class="max-w-6xl mx-auto bg-white border border-gray-200 shadow-lg rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">
      Data Nilai Mahasiswa
    </h1>

    <!-- Alert Pesan -->
    <?php if (isset($_GET['update'])): ?>
      <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-5 border border-green-200">
        ✅ Data berhasil diperbarui!
      </div>
    <?php elseif (isset($_GET['delete'])): ?>
      <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-5 border border-red-200">
        🗑️ Data berhasil dihapus!
      </div>
    <?php endif; ?>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 text-sm">
        <thead class="bg-gray-900 text-white">
          <tr>
            <th class="p-3 border border-gray-700 text-center">No</th>
            <th class="p-3 border border-gray-700 text-left">Nama</th>
            <th class="p-3 border border-gray-700 text-center">Absen</th>
            <th class="p-3 border border-gray-700 text-center">Tugas</th>
            <th class="p-3 border border-gray-700 text-center">UTS</th>
            <th class="p-3 border border-gray-700 text-center">UAS</th>
            <th class="p-3 border border-gray-700 text-center">Nilai Akhir</th>
            <th class="p-3 border border-gray-700 text-center">Status</th>
            <th class="p-3 border border-gray-700 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php
          if ($result->num_rows > 0) {
            $no = 1;
            while ($row = $result->fetch_assoc()) {
              $statusClass = ($row['status'] == 'LULUS')
                ? 'text-green-600 font-semibold'
                : 'text-red-600 font-semibold';

              echo "
              <tr class='hover:bg-gray-50 transition'>
                <td class='p-3 text-center text-gray-700'>{$no}</td>
                <td class='p-3 text-gray-800'>{$row['nama']}</td>
                <td class='p-3 text-center text-gray-700'>{$row['absen']}</td>
                <td class='p-3 text-center text-gray-700'>{$row['tugas']}</td>
                <td class='p-3 text-center text-gray-700'>{$row['uts']}</td>
                <td class='p-3 text-center text-gray-700'>{$row['uas']}</td>
                <td class='p-3 text-center font-bold text-gray-900'>{$row['nilai_akhir']}</td>
                <td class='p-3 text-center {$statusClass}'>{$row['status']}</td>
                <td class='p-3 text-center space-x-2'>
                  <a href='edit.php?id={$row['id']}' 
                     class='inline-block bg-gray-800 hover:bg-gray-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition'>
                     Edit
                  </a>
                  <a href='delete.php?id={$row['id']}'
                     onclick=\"return confirm('Yakin ingin menghapus data ini?');\"
                     class='inline-block bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition'>
                     Hapus
                  </a>
                </td>
              </tr>";
              $no++;
            }
          } else {
            echo "<tr>
                    <td colspan='9' class='text-center py-6 text-gray-500'>
                      Belum ada data mahasiswa.
                    </td>
                  </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include_once "includes/footer.php"; ?>

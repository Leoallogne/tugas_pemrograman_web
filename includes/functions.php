<?php
function hitungNilaiAkhir($absen, $tugas, $uts, $uas): float {
  return ($absen * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
}

function tampilError($pesan) {
  echo "
  <html lang='id'>
  <head><script src='https://cdn.tailwindcss.com'></script></head>
  <body class='bg-gray-100 flex items-center justify-center h-screen'>
    <div class='bg-white shadow-lg rounded-2xl p-6 text-center max-w-sm'>
      <h2 class='text-xl font-semibold text-red-600 mb-4'>❌ Kesalahan</h2>
      <p class='text-gray-700 mb-6'>$pesan</p>
      <a href='../index.php' class='bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition'>
        Kembali ke Form
      </a>
    </div>
  </body>
  </html>
  ";
}
?>

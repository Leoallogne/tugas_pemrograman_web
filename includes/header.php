<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Penilaian Mahasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Font dan transisi lembut */
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

  <!-- 🔹 Navbar -->
  <nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="font-bold text-xl tracking-wide">
        Sistem Penilaian Mahasiswa
      </h1>
      <div class="space-x-6">
        <a href="index.php" class="hover:text-gray-300 transition">Input Nilai</a>
        <a href="lihat.php" class="hover:text-gray-300 transition">Lihat Data</a>
      </div>
    </div>
  </nav>

  <!-- 🔹 Main Wrapper (dibuka di sini, ditutup di footer.php) -->
  <main class="flex-grow">

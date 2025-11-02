# 📘 Sistem Penilaian Mahasiswa (CRUD PHP & MySQL)

Aplikasi web sederhana untuk mengelola data nilai mahasiswa dengan fitur **CRUD (Create, Read, Update, Delete)** menggunakan **PHP**, **MySQL**, dan desain **Tailwind CSS** yang responsif dan profesional.

---

## 🚀 Fitur Utama

* ➕ Tambah data nilai mahasiswa
* 📋 Lihat data nilai lengkap
* ✏️ Edit dan perbarui nilai
* 🗑️ Hapus data mahasiswa
* 🔢 Hitung nilai akhir otomatis berdasarkan bobot
* 💡 Antarmuka profesional hitam–putih yang elegan

---

## 📂 Struktur Folder Proyek

```
tugas_php/
│
├── index.php            # Form input nilai (Create)
├── lihat.php            # Tabel data mahasiswa (Read)
├── edit.php             # Edit data mahasiswa (Update)
├── delete.php           # Hapus data (Delete)
├── hasil.php            # Proses perhitungan nilai & simpan ke DB
│
├── includes/
│   ├── db_connect.php   # Koneksi database MySQL
│   ├── functions.php    # Fungsi bantu dan perhitungan nilai
│   ├── header.php       # Navbar & pembuka halaman
│   └── footer.php       # Penutup halaman
│
└── assets/
    └── js/script.js     # (Opsional) Script tambahan frontend
```

---

## 🧱 Struktur Database

**Nama Database:** `tugas_php`

### Tabel: `nilai_mahasiswa`

| Kolom       | Tipe Data    | Keterangan                       |
| ----------- | ------------ | -------------------------------- |
| id          | INT (AI, PK) | ID unik                          |
| nama        | VARCHAR(100) | Nama mahasiswa                   |
| absen       | FLOAT        | Nilai kehadiran                  |
| tugas       | FLOAT        | Nilai tugas                      |
| uts         | FLOAT        | Nilai UTS                        |
| uas         | FLOAT        | Nilai UAS                        |
| nilai_akhir | FLOAT        | Nilai hasil perhitungan otomatis |
| status      | VARCHAR(20)  | LULUS / TIDAK LULUS              |
| created_at  | TIMESTAMP    | Waktu input data                 |

---

## 🧮 Rumus Perhitungan Nilai

```
Nilai Akhir = (Absen × 0.1) + (Tugas × 0.2) + (UTS × 0.3) + (UAS × 0.4)
```

📘 **Kriteria Kelulusan:**

* ✅ **LULUS** jika nilai akhir ≥ 60
* ❌ **TIDAK LULUS** jika nilai akhir < 60

---

## ⚙️ Cara Menjalankan Proyek

1. Letakkan folder `tugas_php` di direktori server lokal (`htdocs` untuk XAMPP / `Sites` untuk MAMP).
2. Jalankan Apache & MySQL.
3. Buat database baru:

   ```sql
   CREATE DATABASE tugas_php;
   USE tugas_php;
   ```
4. Import tabel sesuai struktur di atas.
5. Buka browser dan akses:

   ```
   http://localhost/tugas_php/
   ```
6. Gunakan menu **Input Nilai** dan **Lihat Data** untuk mencoba fitur CRUD.

---

## 💻 Teknologi yang Digunakan

* **PHP 8+**
* **MySQL**
* **Tailwind CSS (CDN)**
* **HTML5 / CSS3**
* **Prepared Statement (keamanan input)**

---

## 📸 (Opsional) Screenshot Program

* `form_input.png` → Form Input Nilai Mahasiswa
* `tabel_data.png` → Tabel Data Nilai Mahasiswa
* `form_edit.png` → Form Edit Data Nilai
* `hasil_program.png` → Hasil Nilai Akhir

---

## 👨‍💻 Pengembang

**Nama:** Irmabelle
**Mata Kuliah:** Pemrograman Web
**Dosen Pengampu:** Muhammad Fadhil Alhakim, S.Kom., M.Kom.

---

## 🏁 Kesimpulan

Sistem ini berhasil menerapkan operasi CRUD menggunakan PHP & MySQL dengan desain profesional yang mudah digunakan.
Struktur kode modular memudahkan pengembangan lebih lanjut untuk fitur tambahan seperti login admin, pencarian data, atau grafik nilai mahasiswa.

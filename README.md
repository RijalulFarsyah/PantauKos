# PantauKos

Aplikasi web PHP untuk memantau sisa sewa tiap kamar kos.

## Tautan aplikasi
https://pantaukos.infinityfree.me

## Riwayat versi
- Tugas: https://github.com/RijalulFarsyah/PantauKos/releases/tag/Tugas
- UTS: https://github.com/RijalulFarsyah/PantauKos/releases/tag/uts

## Masalah dan pengguna
Pengelola kos kesulitan mengetahui kamar yang kosong atau terisi serta kapan masa sewa tiap kamar berakhir.

## Fitur utama
Mengisi kamar kosong, memperpanjang sewa, dan mengosongkan kamar, serta memantau tanggal berakhir, sisa hari, dan status tiap kamar. Dapat dicoba tanpa login.

## Aturan
- Lama sewa (pengisian dan perpanjangan) 1–12 bulan.
- Perpanjangan dimulai dari tanggal berakhir sebelumnya.
- Tanggal mulai tidak boleh melewati hari ini.
- Sisa < 0 hari: Sudah habis. Sisa 0–7 hari: Segera perpanjang. Selain itu: Aktif.

## Cara menjalankan (XAMPP)
1. Salin folder `pantaukos` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dari XAMPP Control Panel.
3. Buka `http://localhost/pantaukos/`.

Butuh PHP 7.4 atau lebih baru. Tidak memakai database.

## Cara mencoba
Klik kamar A3, isi nama, tanggal mulai, dan lama sewa, lalu tekan **Isi kamar**.
Tombol **Reset data contoh** mengembalikan data awal.

## Keterbatasan
Tanpa login, sehingga siapa pun yang membuka aplikasi dapat mengubah data. Gunakan nama fiktif.
Data disimpan di `data.json`.

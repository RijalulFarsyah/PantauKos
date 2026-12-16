<?php
require __DIR__ . '/functions.php';
date_default_timezone_set('Asia/Makassar');

// Tanggal "hari ini" dibuat tetap agar hasil uji tidak berubah setiap hari.
$hariIni = new DateTimeImmutable('2026-12-10');

// Hasil yang diharapkan ditetapkan lebih dulu, sebelum fungsi dijalankan.
$kasus = [
    ['jalur' => 1, 'simpul' => '1-2-11',          'lama' => 0,  'mulai' => '2026-10-01',
     'harap' => 'Galat: Lama sewa minimal 1 bulan.'],
    ['jalur' => 2, 'simpul' => '1-3-4-11',        'lama' => 13, 'mulai' => '2026-10-01',
     'harap' => 'Galat: Lama sewa maksimal 12 bulan.'],
    ['jalur' => 3, 'simpul' => '1-3-5-6-7-10-11', 'lama' => 3,  'mulai' => '2026-08-01',
     'harap' => 'Berakhir 2026-11-01, sisa -39 hari, Sudah habis'],
    ['jalur' => 4, 'simpul' => '1-3-5-6-8-9-10-11', 'lama' => 1, 'mulai' => '2026-11-15',
     'harap' => 'Berakhir 2026-12-15, sisa 5 hari, Segera perpanjang'],
    ['jalur' => 5, 'simpul' => '1-3-5-6-8-10-11', 'lama' => 3,  'mulai' => '2026-10-01',
     'harap' => 'Berakhir 2027-01-01, sisa 22 hari, Aktif'],
];

foreach ($kasus as &$k) {
    $h = cekSewa($k['lama'], new DateTimeImmutable($k['mulai']), $hariIni);
    $k['aktual'] = isset($h['error'])
        ? 'Galat: ' . $h['error']
        : 'Berakhir ' . $h['berakhir']->format('Y-m-d') . ', sisa ' . $h['sisa'] . ' hari, ' . $h['status'];
    $k['lulus'] = $k['aktual'] === $k['harap'];
}
unset($k);
$jumlahLulus = count(array_filter($kasus, fn($k) => $k['lulus']));

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uji Basis Path - PantauKos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        main { max-width: 980px; }
        .tabel { overflow-x: auto; }
        .tabel table { min-width: 760px; }
        th, td { padding: 8px 10px 8px 0; vertical-align: top; }
        .lulus { background: #cdebd6; }
        .gagal { background: #f8c9c4; }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Uji Basis Path: cekSewa()</h1>
        <p>Fungsi <code>cekSewa()</code> di <code>functions.php</code> (baris 12&ndash;32).
           Tanggal hari ini ditetapkan 10 Desember 2026.
           Kompleksitas siklomatik: 5, jadi ada 5 jalur independen.</p>
        <p><a href="index.php">Kembali ke aplikasi</a></p>
    </header>

    <section class="tabel">
        <table>
            <tr>
                <th>Jalur</th><th>Urutan simpul</th><th>Masukan</th>
                <th>Hasil diharapkan</th><th>Hasil aktual</th><th>Status</th>
            </tr>
            <?php foreach ($kasus as $k): ?>
                <tr>
                    <td><?= $k['jalur'] ?></td>
                    <td><?= e($k['simpul']) ?></td>
                    <td>lama <?= $k['lama'] ?> bulan, mulai <?= e($k['mulai']) ?></td>
                    <td><?= e($k['harap']) ?></td>
                    <td><?= e($k['aktual']) ?></td>
                    <td><b class="label <?= $k['lulus'] ? 'lulus' : 'gagal' ?>"><?= $k['lulus'] ? 'Lulus' : 'Gagal' ?></b></td>
                </tr>
            <?php endforeach ?>
        </table>
        <p><b><?= $jumlahLulus ?> dari <?= count($kasus) ?> jalur lulus.</b></p>
    </section>
</main>
</body>
</html>

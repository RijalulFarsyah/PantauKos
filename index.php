<?php
require __DIR__ . '/functions.php';
date_default_timezone_set('Asia/Makassar');

$hariIni = new DateTimeImmutable('today');
$kamar = muatData($hariIni);
$error = '';
$form = ['nama' => '', 'mulai' => $hariIni->format('Y-m-d'), 'lama' => '1'];

$pilih = $_GET['kamar'] ?? 'A3';
if (!is_string($pilih) || !array_key_exists($pilih, $kamar)) {
    $pilih = 'A1';
}

$pesanOk = [
    'isi'        => 'Kamar berhasil diisi.',
    'perpanjang' => 'Sewa berhasil diperpanjang.',
    'kosong'     => 'Kamar berhasil dikosongkan.',
];
$ok = is_string($_GET['ok'] ?? null) ? ($pesanOk[$_GET['ok']] ?? '') : '';
$tanyaKosong = ($_GET['konfirmasi'] ?? '') === 'kosongkan' && $kamar[$pilih] !== null;

function selesai(array $kamar, string $pilih, string $ok): ?string
{
    if (!simpanData($kamar)) {
        return 'Data gagal disimpan. Periksa izin tulis folder.';
    }
    header('Location: index.php?kamar=' . urlencode($pilih) . '&ok=' . $ok . '#detail');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = is_string($_POST['aksi'] ?? null) ? $_POST['aksi'] : '';
    foreach (array_keys($form) as $k) {
        $form[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : $form[$k];
    }
    $lama = filter_var($form['lama'], FILTER_VALIDATE_INT);

    if ($aksi === 'reset') {
        $error = simpanData(dataContoh($hariIni)) ? '' : 'Data gagal disimpan. Periksa izin tulis folder.';
        if ($error === '') {
            header('Location: index.php');
            exit;
        }
    } elseif ($aksi === 'isi') {
        $mulai = bacaTanggal($form['mulai']);
        if ($kamar[$pilih] !== null) {
            $error = "Kamar $pilih sudah terisi.";
        } elseif ($form['nama'] === '' || strlen($form['nama']) > 50) {
            $error = 'Isi nama penyewa, maksimal 50 karakter.';
        } elseif (!$mulai || $mulai > $hariIni) {
            $error = 'Tanggal mulai harus valid dan tidak melewati hari ini.';
        } elseif ($lama === false) {
            $error = 'Lama sewa harus berupa bilangan bulat.';
        } else {
            $hasil = cekSewa($lama, $mulai, $hariIni);
            if (isset($hasil['error'])) {
                $error = $hasil['error'];
            } else {
                $kamar[$pilih] = ['nama' => $form['nama'], 'mulai' => $form['mulai'], 'lama' => $lama];
                $error = selesai($kamar, $pilih, 'isi');
            }
        }
    } elseif ($aksi === 'perpanjang') {
        if ($kamar[$pilih] === null) {
            $error = "Kamar $pilih masih kosong.";
        } elseif ($lama === false) {
            $error = 'Lama perpanjangan harus berupa bilangan bulat.';
        } else {
            $lalu = cekSewa($kamar[$pilih]['lama'], bacaTanggal($kamar[$pilih]['mulai']), $hariIni);
            $hasil = cekSewa($lama, $lalu['berakhir'], $hariIni);
            if (isset($hasil['error'])) {
                $error = $hasil['error'];
            } else {
                $kamar[$pilih]['mulai'] = $lalu['berakhir']->format('Y-m-d');
                $kamar[$pilih]['lama'] = $lama;
                $error = selesai($kamar, $pilih, 'perpanjang');
            }
        }
    } elseif ($aksi === 'kosongkan') {
        if ($kamar[$pilih] === null) {
            $error = "Kamar $pilih sudah kosong.";
        } else {
            $kamar[$pilih] = null;
            $error = selesai($kamar, $pilih, 'kosong');
        }
    }
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function keteranganSisa(int $sisa): string
{
    return $sisa < 0 ? 'Lewat ' . abs($sisa) . ' hari' : "Sisa $sisa hari";
}

$warna = ['Aktif' => 'aktif', 'Segera perpanjang' => 'segera', 'Sudah habis' => 'habis'];
$info = [];
$terisi = $perhatian = 0;
foreach ($kamar as $no => $k) {
    if ($k === null) {
        $info[$no] = null;
        continue;
    }
    $info[$no] = cekSewa($k['lama'], bacaTanggal($k['mulai']), $hariIni);
    $terisi++;
    if ($info[$no]['status'] !== 'Aktif') {
        $perhatian++;
    }
}
$d = $kamar[$pilih];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PantauKos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <h1>PantauKos</h1>
        <p>Pantau sisa sewa tiap kamar. Hari ini <?= tanggalIndo($hariIni) ?>.</p>
    </header>

    <dl class="ringkasan">
        <div><dt>Total kamar</dt><dd><?= count($kamar) ?></dd></div>
        <div><dt>Terisi</dt><dd><?= $terisi ?></dd></div>
        <div><dt>Kosong</dt><dd><?= count($kamar) - $terisi ?></dd></div>
        <div><dt>Perlu perhatian</dt><dd><?= $perhatian ?></dd></div>
    </dl>

    <nav class="denah" aria-label="Daftar kamar">
        <?php foreach ($info as $no => $i): ?>
            <a href="?kamar=<?= e($no) ?>#detail"
               class="pintu <?= $i ? $warna[$i['status']] : 'kosong' ?>"
               <?= $no === $pilih ? 'aria-current="true"' : '' ?>>
                <strong><?= e($no) ?></strong>
                <span><?= $i ? e($i['status']) : 'Kosong' ?></span>
                <small><?= $i ? keteranganSisa($i['sisa']) : 'Siap diisi' ?></small>
            </a>
        <?php endforeach ?>
    </nav>

    <section id="detail">
        <h2>Kamar <?= e($pilih) ?></h2>
        <?php if ($ok): ?>
            <p class="sukses" role="status"><?= e($ok) ?></p>
        <?php endif ?>
        <?php if ($error): ?>
            <p class="galat" role="alert"><?= e($error) ?></p>
        <?php endif ?>

        <?php if ($d === null): ?>
            <form method="post" action="?kamar=<?= e($pilih) ?>#detail">
                <label>Nama penyewa
                    <input name="nama" value="<?= e($form['nama']) ?>" placeholder="Contoh: Andi">
                </label>
                <label>Tanggal mulai sewa
                    <input type="date" name="mulai" value="<?= e($form['mulai']) ?>">
                </label>
                <label>Lama sewa (1–12 bulan)
                    <input type="number" name="lama" value="<?= e($form['lama']) ?>">
                </label>
                <button name="aksi" value="isi">Isi kamar</button>
            </form>
        <?php else: $i = $info[$pilih]; ?>
            <table>
                <tr><th>Penyewa</th><td><?= e($d['nama']) ?></td></tr>
                <tr><th>Mulai periode</th><td><?= tanggalIndo(bacaTanggal($d['mulai'])) ?></td></tr>
                <tr><th>Lama periode</th><td><?= (int) $d['lama'] ?> bulan</td></tr>
                <tr><th>Berakhir</th><td><?= tanggalIndo($i['berakhir']) ?></td></tr>
                <tr><th>Sisa sewa</th><td><?= keteranganSisa($i['sisa']) ?></td></tr>
                <tr><th>Status</th><td><b class="label <?= $warna[$i['status']] ?>"><?= $i['status'] ?></b></td></tr>
            </table>

            <form method="post" action="?kamar=<?= e($pilih) ?>#detail" class="aksi">
                <label>Perpanjang sewa (1–12 bulan)
                    <input type="number" name="lama" value="<?= e($form['lama']) ?>">
                </label>
                <button name="aksi" value="perpanjang">Perpanjang</button>
            </form>

            <?php if ($tanyaKosong): ?>
                <form method="post" action="?kamar=<?= e($pilih) ?>#detail" class="konfirmasi">
                    <p>Kosongkan kamar <?= e($pilih) ?>? Data penyewa akan dihapus.</p>
                    <button name="aksi" value="kosongkan" class="bahaya">Ya, kosongkan</button>
                    <a class="tombol" href="?kamar=<?= e($pilih) ?>#detail">Batal</a>
                </form>
            <?php else: ?>
                <a class="tombol" href="?kamar=<?= e($pilih) ?>&amp;konfirmasi=kosongkan#detail">Kosongkan kamar</a>
            <?php endif ?>
        <?php endif ?>
    </section>

    <form method="post" class="reset">
        <button name="aksi" value="reset">Reset data contoh</button>
    </form>
</main>
</body>
</html>

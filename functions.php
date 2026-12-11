<?php
const FILE_DATA = __DIR__ . '/data.json';

// Tambah bulan; bila tanggalnya tidak ada, pakai hari terakhir bulan tujuan.
function tambahBulan(DateTimeImmutable $tgl, int $bulan): DateTimeImmutable
{
    $awal = $tgl->modify('first day of this month')->modify("+$bulan months");
    $hari = min((int) $tgl->format('j'), (int) $awal->format('t'));
    return $awal->setDate((int) $awal->format('Y'), (int) $awal->format('n'), $hari);
}

function cekSewa(int $lama, DateTimeImmutable $mulai, DateTimeImmutable $hariIni): array
{
    if ($lama < 1) {
        return ['error' => 'Lama sewa minimal 1 bulan.'];
    }
    if ($lama > 12) {
        return ['error' => 'Lama sewa maksimal 12 bulan.'];
    }

    $berakhir = tambahBulan($mulai, $lama);
    $sisa = (int) $hariIni->diff($berakhir)->format('%r%a');

    $status = 'Aktif';
    if ($sisa < 0) {
        $status = 'Sudah habis';
    } elseif ($sisa <= 7) {
        $status = 'Segera perpanjang';
    }

    return ['berakhir' => $berakhir, 'sisa' => $sisa, 'status' => $status];
}

function bacaTanggal(string $teks): ?DateTimeImmutable
{
    $tgl = DateTimeImmutable::createFromFormat('!Y-m-d', $teks);
    return ($tgl && $tgl->format('Y-m-d') === $teks) ? $tgl : null;
}

function tanggalIndo(DateTimeImmutable $tgl): string
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $tgl->format('j') . ' ' . $bulan[(int) $tgl->format('n')] . ' ' . $tgl->format('Y');
}

// Data contoh dibuat relatif terhadap hari ini agar semua status selalu terlihat.
function dataContoh(DateTimeImmutable $hariIni): array
{
    $isi = fn(string $nama, DateTimeImmutable $mulai, int $lama) =>
        ['nama' => $nama, 'mulai' => $mulai->format('Y-m-d'), 'lama' => $lama];

    return [
        'A1' => $isi('Rani (contoh)', $hariIni->modify('-69 days'), 3),
        'A2' => $isi('Dimas (contoh)', $hariIni->modify('-26 days'), 1),
        'A3' => null,
        'A4' => $isi('Sinta (contoh)', $hariIni->modify('-130 days'), 3),
        'A5' => $isi('Bayu (contoh)', $hariIni->modify('-10 days'), 6),
        'A6' => null,
    ];
}

function simpanData(array $kamar): bool
{
    return file_put_contents(FILE_DATA, json_encode($kamar, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function muatData(DateTimeImmutable $hariIni): array
{
    $data = is_file(FILE_DATA) ? json_decode((string) file_get_contents(FILE_DATA), true) : null;
    return is_array($data) ? $data : dataContoh($hariIni);
}

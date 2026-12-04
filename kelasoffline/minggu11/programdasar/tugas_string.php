<?php
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$kalimat = ' Belajar PHP Itu Seru ';
$kode = 'INF-2026-0042';
$hasilKalimat = [
    'panjang' => strlen($kalimat),
    'panjangRapi' => strlen(trim($kalimat)),
    'besar' => strtoupper(trim($kalimat)),
    'kecil' => strtolower(trim($kalimat)),
];
$hasilKode = [
    'awalan' => substr($kode, 0, 3),
    'tahun' => substr($kode, 4, 4),
    'nomor' => substr($kode, -4),
    'lengkap' => substr($kode, 4),
];

$nama = trim(' Budi Santoso ');
$bagianNama = explode(' ', $nama);
$depan = $bagianNama[0];
$belakang = end($bagianNama);
$inisial = strtoupper(substr($depan, 0, 1) . substr($belakang, 0, 1));
$username = strtolower(substr($depan, 0, 6) . substr($belakang, 0, 3));

$nomor = '08123456789';
$nomorSamaran = substr($nomor, 0, 3)
    . str_repeat('*', strlen($nomor) - 5)
    . substr($nomor, -2);

$buah = array_map('trim', explode(',', 'apel, jeruk, mangga'));
$hasilPendukung = [
    'ganti' => str_replace('PHP', 'PHP 8', 'Belajar PHP'),
    'posisi' => strpos('Belajar PHP', 'PHP'),
    'ada' => str_contains('Belajar PHP', 'PHP'),
    'array' => json_encode($buah, JSON_UNESCAPED_UNICODE),
    'gabung' => implode(' - ', $buah),
    'isi' => str_pad('7', 3, '0', STR_PAD_LEFT),
    'ulang' => str_repeat('*', 3),
];
$utf8 = 'Café';
$potonganUtf8Biasa = substr($utf8, 0, 4);
$potonganUtf8Benar = mb_substr($utf8, 0, 4, 'UTF-8');
$hasilUtf8 = [
    'byte' => strlen($utf8),
    'karakter' => mb_strlen($utf8, 'UTF-8'),
    'besarBiasa' => strtoupper($utf8),
    'besarMb' => mb_strtoupper($utf8, 'UTF-8'),
    'byteTerpotong' => bin2hex($potonganUtf8Biasa),
    'potongan' => $potonganUtf8Benar,
];

$teksAman = 'Tom & Jerry <3';
$potongDulu = htmlspecialchars(
    substr($teksAman, 0, 6),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$escapeDulu = substr(
    htmlspecialchars($teksAman, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    0,
    6
);

$s = 'budi';
strtoupper($s);
$quiz = [
    ['Soal 1', strlen('PHP 8')],
    ['Soal 2', strtoupper(substr('belajar', 0, 3))],
    ['Soal 3', substr('Pemrograman', -3, 2)],
    ['Soal 4', $s],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengerjaan Tugas String PHP</title>
</head>
<body>
    <h1>Pengerjaan Tugas: String PHP</h1>

    <section>
        <h2>1. Menghitung panjang dan mengubah huruf</h2>
        <ul>
            <li>Panjang termasuk spasi tepi: <strong><?= $hasilKalimat['panjang'] ?> byte</strong></li>
            <li>Panjang setelah <code>trim()</code>: <strong><?= $hasilKalimat['panjangRapi'] ?> byte</strong></li>
            <li>Huruf besar: <strong><?= h($hasilKalimat['besar']) ?></strong></li>
            <li>Huruf kecil: <strong><?= h($hasilKalimat['kecil']) ?></strong></li>
        </ul>
    </section>

    <section>
        <h2>2. Mengambil bagian kode</h2>
        <ul>
            <li>Kode awalan: <strong><?= h($hasilKode['awalan']) ?></strong></li>
            <li>Tahun: <strong><?= h($hasilKode['tahun']) ?></strong></li>
            <li>Nomor akhir: <strong><?= h($hasilKode['nomor']) ?></strong></li>
            <li>Tahun dan nomor: <strong><?= h($hasilKode['lengkap']) ?></strong></li>
        </ul>
    </section>

    <section>
        <h2>3. Membuat username dan inisial</h2>
        <p>Nama: <strong><?= h($nama) ?></strong></p>
        <p>Inisial: <strong><?= h($inisial) ?></strong></p>
        <p>Username: <strong><?= h($username) ?></strong></p>
    </section>

    <section>
        <h2>4. Menyamarkan data</h2>
        <p>Nomor samaran: <strong><?= h($nomorSamaran) ?></strong></p>
    </section>

    <section>
        <h2>5. Fungsi string pendukung</h2>
        <ul>
            <li><code>str_replace()</code>: <strong><?= h($hasilPendukung['ganti']) ?></strong></li>
            <li><code>strpos()</code>: <strong><?= $hasilPendukung['posisi'] ?></strong></li>
            <li><code>str_contains()</code>: <strong><?= $hasilPendukung['ada'] ? 'true' : 'false' ?></strong></li>
            <li><code>explode()</code>: <strong><?= h($hasilPendukung['array']) ?></strong></li>
            <li><code>implode()</code>: <strong><?= h($hasilPendukung['gabung']) ?></strong></li>
            <li><code>str_pad()</code>: <strong><?= h($hasilPendukung['isi']) ?></strong></li>
            <li><code>str_repeat()</code>: <strong><?= h($hasilPendukung['ulang']) ?></strong></li>
        </ul>
    </section>

    <section>
        <h2>6. UTF-8 dan fungsi <code>mb_*</code></h2>
        <table>
            <thead><tr><th>Contoh</th><th>Hasil</th></tr></thead>
            <tbody>
                <tr><td><code>strlen()</code></td><td><?= $hasilUtf8['byte'] ?> byte</td></tr>
                <tr><td><code>mb_strlen()</code></td><td><?= $hasilUtf8['karakter'] ?> karakter</td></tr>
                <tr><td><code>strtoupper()</code></td><td><?= h($hasilUtf8['besarBiasa']) ?></td></tr>
                <tr><td><code>mb_strtoupper()</code></td><td><?= h($hasilUtf8['besarMb']) ?></td></tr>
                <tr><td><code>substr()</code></td><td>Byte hasil: <code><?= h($hasilUtf8['byteTerpotong']) ?></code> (potongan karakter dapat rusak)</td></tr>
                <tr><td><code>mb_substr()</code></td><td><?= h($hasilUtf8['potongan']) ?></td></tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>7. Potong dulu, baru escape</h2>
        <p>Hasil benar (teks dipotong dulu):</p>
        <p>Hasil aman: <code><?= h($potongDulu) ?></code></p>
        <p>Hasil keliru (teks di-escape sebelum dipotong):</p>
        <p>Contoh hasil terpotong: <code><?= h($escapeDulu) ?></code></p>
    </section>

    <section>
        <h2>8. Jawaban kuis kilat</h2>
        <table>
            <thead><tr><th>Soal</th><th>Hasil</th></tr></thead>
            <tbody>
                <?php foreach ($quiz as [$kodeKuis, $jawaban]): ?>
                    <tr><td><code><?= h($kodeKuis) ?></code></td><td><?= h((string) $jawaban) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Fungsi seperti <code>strtoupper()</code> menghasilkan string baru. Jika hasilnya tidak disimpan, variabel awal tetap sama.</p>
    </section>
</body>
</html>

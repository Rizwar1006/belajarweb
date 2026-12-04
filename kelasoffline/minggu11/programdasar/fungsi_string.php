<?php
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$kalimat = ' Belajar PHP Itu Seru ';
$kalimatRapi = trim($kalimat);
$kode = 'INF-2026-0042';
$nama = trim(' Budi Santoso ');
$kataNama = explode(' ', $nama);
$depan = $kataNama[0];
$belakang = end($kataNama);
$inisial = strtoupper(substr($depan, 0, 1) . substr($belakang, 0, 1));
$username = strtolower(substr($depan, 0, 6) . substr($belakang, 0, 3));
$nomor = '08123456789';
$nomorSamaran = substr($nomor, 0, 3)
    . str_repeat('*', max(0, strlen($nomor) - 5))
    . substr($nomor, -2);
$utf8 = 'Café';
$teksAsli = 'Tom & Jerry <3';
$potonganAman = htmlspecialchars(substr($teksAsli, 0, 6), ENT_QUOTES, 'UTF-8');
$teksDiEscape = htmlspecialchars($teksAsli, ENT_QUOTES, 'UTF-8');
$potonganRusak = substr($teksDiEscape, 0, 6);

$quiz = [
    ['Kode', 'Hasil'],
    ['strlen("PHP 8")', strlen('PHP 8')],
    ['strtoupper(substr("belajar", 0, 3))', strtoupper(substr('belajar', 0, 3))],
    ['substr("Pemrograman", -3, 2)', substr('Pemrograman', -3, 2)],
    ['$s = "budi"; strtoupper($s); echo $s;', 'budi'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>String dan Manipulasi PHP</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #20233d;
            --muted: #64708a;
            --paper: #fff;
            --surface: #eef1fa;
            --accent: #f0a000;
            --blue: #4c5c97;
            --code: #201d3d;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #171721;
            color: var(--ink);
            font: 16px/1.6 Arial, sans-serif;
        }
        header {
            padding: 48px 20px;
            background: var(--code);
            color: white;
            text-align: center;
        }
        header h1 { margin: 0; font-size: clamp(30px, 5vw, 48px); }
        header p { margin: 10px auto 0; max-width: 700px; color: #d7d9e8; }
        main { width: min(100% - 28px, 1050px); margin: 24px auto; }
        section {
            margin: 18px 0;
            padding: clamp(20px, 4vw, 36px);
            border-radius: 12px;
            background: var(--paper);
        }
        h2 { margin: 0 0 20px; font-size: clamp(23px, 3vw, 30px); }
        h3 { margin: 0 0 10px; font-size: 18px; }
        p { margin: 8px 0; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .card {
            min-width: 0;
            padding: 18px;
            border-radius: 9px;
            background: var(--surface);
        }
        .tag {
            display: inline-block;
            margin: 3px;
            padding: 3px 12px;
            border-radius: 18px;
            background: var(--blue);
            color: white;
            font: 13px/1.8 monospace;
        }
        pre {
            overflow-x: auto;
            margin: 12px 0;
            padding: 15px;
            border-radius: 7px;
            background: var(--code);
            color: #f4f2ff;
            font: 13px/1.6 Consolas, monospace;
            white-space: pre-wrap;
        }
        code { font-family: Consolas, monospace; }
        .result { color: var(--muted); }
        .result strong { color: var(--ink); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #d9deeb; text-align: left; }
        th { background: var(--blue); color: white; }
        tbody tr:nth-child(even) { background: var(--surface); }
        .note {
            margin-top: 16px;
            padding: 14px 18px;
            border-radius: 8px;
            background: #e8edff;
        }
        .warning { background: #fff0cb; }
        footer { padding: 24px; color: #d7d9e8; text-align: center; }
        @media (max-width: 680px) {
            .grid, .three { grid-template-columns: 1fr; }
            section { padding: 20px; }
            th, td { padding: 7px; font-size: 14px; }
        }
    </style>
</head>
<body>
<header>
    <h1>String dan Manipulasi PHP</h1>
    <p>Ringkasan fungsi string, contoh penggunaannya, serta cara mengolah teks dengan aman.</p>
</header>

<main>
    <section>
        <h2>Peta Fungsi String</h2>
        <div class="grid">
            <article class="card">
                <h3>Ukuran</h3>
                <span class="tag">strlen()</span>
                <span class="tag">mb_strlen()</span>
                <span class="tag">str_word_count()</span>
            </article>
            <article class="card">
                <h3>Huruf besar dan kecil</h3>
                <span class="tag">strtoupper()</span>
                <span class="tag">strtolower()</span>
                <span class="tag">ucfirst()</span>
                <span class="tag">ucwords()</span>
            </article>
            <article class="card">
                <h3>Potong dan rapikan</h3>
                <span class="tag">substr()</span>
                <span class="tag">mb_substr()</span>
                <span class="tag">trim()</span>
            </article>
            <article class="card">
                <h3>Cari, ganti, dan susun</h3>
                <span class="tag">strpos()</span>
                <span class="tag">str_contains()</span>
                <span class="tag">str_replace()</span>
                <span class="tag">explode()</span>
                <span class="tag">implode()</span>
                <span class="tag">str_pad()</span>
                <span class="tag">str_repeat()</span>
            </article>
        </div>
    </section>

    <section>
        <h2>Ukuran dan Huruf</h2>
        <div class="grid">
            <article class="card">
                <h3><code>strlen()</code> dan <code>trim()</code></h3>
                <pre>$kalimat = " Belajar PHP Itu Seru ";
echo strlen($kalimat);
echo strlen(trim($kalimat));</pre>
                <p class="result">Jumlah byte (strlen): <strong><?= strlen($kalimat) ?></strong></p>
                <p class="result">Jumlah karakter (mb_strlen): <strong><?= mb_strlen($kalimat, 'UTF-8') ?></strong></p>
                <p class="result">Setelah spasi tepi dibuang: <strong><?= strlen($kalimatRapi) ?></strong></p>
            </article>
            <article class="card">
                <h3>Ubah huruf</h3>
                <pre>strtoupper("php dasar");
strtolower("PHP DASAR");
ucfirst("budi santoso");
ucwords("budi santoso");</pre>
                <p class="result">Hasil: <strong>PHP DASAR</strong>, <strong>php dasar</strong>, <strong>Budi santoso</strong>, <strong>Budi Santoso</strong></p>
                <p class="result">String asli tidak berubah kecuali hasil fungsi disimpan.</p>
            </article>
        </div>
    </section>

    <section>
        <h2><code>substr()</code>: Mengambil Potongan</h2>
        <p><code>substr(string $teks, int $mulai, ?int $panjang = null)</code></p>
        <div class="grid three">
            <article class="card"><code>substr("Pemrograman", 0, 4)</code><p>Hasil: <strong>Pemr</strong></p></article>
            <article class="card"><code>substr("Pemrograman", 4)</code><p>Hasil: <strong>ograman</strong></p></article>
            <article class="card"><code>substr("Pemrograman", -3)</code><p>Hasil: <strong>man</strong></p></article>
            <article class="card"><code>substr("Pemrograman", 2, 5)</code><p>Hasil: <strong>mrogr</strong></p></article>
            <article class="card"><code>substr("Pemrograman", 2, -2)</code><p>Hasil: <strong>mrogram</strong></p></article>
            <article class="card">
                <h3>Kode produk</h3>
                <pre>$kode = "INF-2026-0042";
substr($kode, 0, 3);
substr($kode, 4, 4);
substr($kode, -4);</pre>
                <p class="result">Hasil: <strong>INF</strong>, <strong>2026</strong>, <strong>0042</strong></p>
            </article>
        </div>
        <div class="note warning">Jika indeks awal melewati panjang teks, PHP 8 mengembalikan string kosong.</div>
    </section>

    <section>
        <h2>Fungsi Pendukung</h2>
        <table>
            <thead><tr><th>Fungsi</th><th>Kegunaan</th><th>Contoh hasil</th></tr></thead>
            <tbody>
                <tr><td><code>trim()</code></td><td>Membuang spasi di awal dan akhir.</td><td><code>trim(" hai ")</code> → <code>"hai"</code></td></tr>
                <tr><td><code>str_replace()</code></td><td>Mengganti bagian teks.</td><td><code>str_replace("PHP", "PHP 8", "Belajar PHP")</code> → <code>Belajar PHP 8</code></td></tr>
                <tr><td><code>strpos()</code></td><td>Mencari posisi pertama teks.</td><td><code>strpos("Belajar PHP", "PHP")</code> → <code>8</code></td></tr>
                <tr><td><code>str_contains()</code></td><td>Mengecek apakah teks mengandung bagian tertentu (PHP 8+).</td><td><code>str_contains("Belajar PHP", "PHP")</code> → <code>true</code></td></tr>
                <tr><td><code>explode()</code></td><td>Memecah teks menjadi array.</td><td><code>explode(",", "a,b")</code> → <code>["a", "b"]</code></td></tr>
                <tr><td><code>implode()</code></td><td>Menggabungkan array menjadi teks.</td><td><code>implode("-", ["a", "b"])</code> → <code>a-b</code></td></tr>
                <tr><td><code>str_pad()</code></td><td>Menambahkan karakter pengisi.</td><td><code>str_pad("7", 3, "0", STR_PAD_LEFT)</code> → <code>007</code></td></tr>
                <tr><td><code>str_repeat()</code></td><td>Mengulang teks beberapa kali.</td><td><code>str_repeat("*", 3)</code> → <code>***</code></td></tr>
            </tbody>
        </table>
        <div class="note">Saat memakai <code>strpos()</code>, cek hasil dengan <code>!== false</code>, karena posisi <code>0</code> adalah hasil valid.</div>
    </section>

    <section>
        <h2>Penerapan: Username, Inisial, dan Data Samaran</h2>
        <div class="grid">
            <article class="card">
                <h3>Username dan inisial</h3>
                <pre>$nama = trim(" Budi Santoso ");
$kata = explode(" ", $nama);
$depan = $kata[0];
$belakang = end($kata);
$inisial = strtoupper(
    substr($depan, 0, 1) . substr($belakang, 0, 1)
);
$username = strtolower(
    substr($depan, 0, 6) . substr($belakang, 0, 3)
);</pre>
                <p class="result">Inisial: <strong><?= h($inisial) ?></strong></p>
                <p class="result">Username: <strong><?= h($username) ?></strong></p>
            </article>
            <article class="card">
                <h3>Menyamarkan nomor</h3>
                <pre>$nomor = "08123456789";
$samaran = substr($nomor, 0, 3)
    . str_repeat("*", strlen($nomor) - 5)
    . substr($nomor, -2);</pre>
                <p class="result">Hasil: <strong><?= h($nomorSamaran) ?></strong></p>
                <p class="result">Tampilkan hanya bagian yang memang perlu diperlihatkan.</p>
            </article>
        </div>
    </section>

    <section>
        <h2>Teks UTF-8: Gunakan <code>mb_*</code></h2>
        <table>
            <thead><tr><th>Tujuan</th><th>Fungsi biasa (byte)</th><th>Fungsi multibyte (karakter)</th></tr></thead>
            <tbody>
                <tr><td>Hitung panjang <code>Café</code></td><td><code>strlen()</code> → <?= strlen($utf8) ?></td><td><code>mb_strlen()</code> → <?= mb_strlen($utf8, 'UTF-8') ?></td></tr>
                <tr><td>Ubah huruf</td><td><code>strtoupper("café")</code> → <code><?= h(strtoupper($utf8)) ?></code></td><td><code>mb_strtoupper("café")</code> → <code><?= h(mb_strtoupper($utf8, 'UTF-8')) ?></code></td></tr>
                <tr><td>Potong 4 karakter</td><td><code>substr()</code> dapat memotong byte dan merusak teks.</td><td><code>mb_substr("Café", 0, 4)</code> → <code><?= h(mb_substr($utf8, 0, 4, 'UTF-8')) ?></code></td></tr>
            </tbody>
        </table>
        <div class="note">Untuk teks pengguna seperti nama, komentar, dan pesan, gunakan fungsi <code>mb_*</code> agar pengolahan UTF-8 menghitung karakter dengan benar.</div>
    </section>

    <section>
        <h2>Potong Dulu, Baru Escape</h2>
        <div class="grid">
            <article class="card">
                <h3>Keliru: escape lalu potong</h3>
                <pre>$teks = "Tom &amp; Jerry &lt;3";
$aman = htmlspecialchars($teks);
$hasil = substr($aman, 0, 6);</pre>
                <p class="result">Pemotongan dapat memutus entitas HTML seperti <code>&amp;amp;</code>.</p>
                <p class="result">Contoh hasil rusak: <code><?= h($potonganRusak) ?></code></p>
            </article>
            <article class="card">
                <h3>Benar: potong teks asli, lalu escape</h3>
                <pre>$teks = "Tom &amp; Jerry &lt;3";
$potongan = substr($teks, 0, 6);
$aman = htmlspecialchars($potongan);</pre>
                <p class="result">Potongan aman: <code><?= h($potonganAman) ?></code></p>
                <p class="result">Gunakan <code>mb_substr()</code> jika potongan harus berdasarkan karakter UTF-8.</p>
            </article>
        </div>
    </section>

    <section>
        <h2>Praktik Efisien dan Aman</h2>
        <div class="grid three">
            <article class="card"><h3>Batasi panjang input</h3><p>Periksa panjang dengan <code>strlen()</code> atau <code>mb_strlen()</code> sebelum mengolah teks.</p></article>
            <article class="card"><h3>Escape saat output</h3><p>Pakai <code>htmlspecialchars()</code> saat menampilkan teks pengguna.</p></article>
            <article class="card"><h3>Potong sebelum escape</h3><p>Memotong teks yang sudah di-escape dapat merusak entitas seperti <code>&amp;amp;</code>.</p></article>
            <article class="card"><h3>Gunakan fungsi UTF-8</h3><p>Pilih <code>mb_*</code> untuk teks multibyte agar karakter tidak rusak.</p></article>
            <article class="card"><h3>Normalisasi sekali</h3><p>Lakukan <code>trim()</code> dan perubahan huruf di awal, lalu bandingkan dengan <code>===</code>.</p></article>
            <article class="card"><h3>Jangan ubah password</h3><p>Jangan memakai <code>strtolower()</code> atau <code>substr()</code> pada password. Gunakan <code>password_hash()</code>.</p></article>
        </div>
    </section>

    <section>
        <h2>Kuis Kilat: Tebak Hasilnya</h2>
        <table>
            <thead><tr><th>Potongan kode</th><th>Hasil</th></tr></thead>
            <tbody>
                <?php foreach (array_slice($quiz, 1) as [$kodeKuis, $jawaban]): ?>
                    <tr><td><code><?= h($kodeKuis) ?></code></td><td><?= h((string) $jawaban) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="note">Fungsi string umumnya mengembalikan string baru. Simpan hasilnya jika ingin menggunakannya kembali.</div>
    </section>
</main>
<footer>Ringkasan fungsi string PHP · Minggu 11</footer>
</body>
</html>

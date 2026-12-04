<?php
function uji($nama, $aktual, $harapan) {
    return [
        "nama"    => $nama,
        "aktual"  => var_export($aktual, true),
        "harapan" => var_export($harapan, true),
        "lulus"   => $aktual === $harapan,
    ];
}

$hasil = [
    uji("strlen",                  strlen("Pemrograman"),            11),
    uji("strtoupper",              strtoupper("php dasar"),          "PHP DASAR"),
    uji("strtolower",              strtolower("PHP DASAR"),          "php dasar"),
    uji("substr (awal)",           substr("Pemrograman", 0, 4),      "Pemr"),
    uji("substr (tanpa panjang)",  substr("Pemrograman", 4),         "ograman"),
    uji("substr (negatif)",        substr("Pemrograman", -3),        "man"),
    uji("substr (tengah)",         substr("Pemrograman", 2, 5),      "mrogr"),
    uji("substr (di luar teks)",   substr("Pemrograman", 50),        ""),
    uji("strlen teks UTF-8",       strlen("Café"),                   4),   // sengaja FAIL
    uji("mb_strlen teks UTF-8",    mb_strlen("Café"),                4),
];

$lulus = count(array_filter($hasil, fn($h) => $h['lulus']));
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Uji Fungsi String</title></head>
<body>
<h2>Hasil Pengujian: <?= $lulus ?> dari <?= count($hasil) ?> lulus</h2>
<table border="1" cellpadding="6">
  <tr><th>Status</th><th>Pengujian</th><th>Aktual</th><th>Harapan</th></tr>
  <?php foreach ($hasil as $h): ?>
    <tr style="color:<?= $h['lulus'] ? 'green' : 'red' ?>">
      <td><b><?= $h['lulus'] ? "PASS" : "FAIL" ?></b></td>
      <td><?= htmlspecialchars($h['nama']) ?></td>
      <td><?= htmlspecialchars($h['aktual']) ?></td>
      <td><?= htmlspecialchars($h['harapan']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<p>FAIL disengaja: strlen("Café") menghitung 5 byte, bukan 4 karakter. Perbaikannya: mb_strlen().</p>
</body>
</html>

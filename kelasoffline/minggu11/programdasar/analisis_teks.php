<?php
$errors = [];
$hasil  = [];
$teks = $mulai = $panjang = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teks    = trim($_POST['teks'] ?? "");
    $mulai   = trim($_POST['mulai'] ?? "");
    $panjang = trim($_POST['panjang'] ?? "");

    // 1. rapikan dan validasi
    if ($teks === "") {
        $errors[] = "Teks wajib diisi.";
    } elseif (mb_strlen($teks) > 200) {
        $errors[] = "Teks maksimal 200 karakter.";
    }

    $opsiMulai   = ["options" => ["min_range" => 0]];
    $opsiPanjang = ["options" => ["min_range" => 1]];
    $m = filter_var($mulai, FILTER_VALIDATE_INT, $opsiMulai);
    $p = filter_var($panjang, FILTER_VALIDATE_INT, $opsiPanjang);
    if ($m === false) { $errors[] = "Posisi awal harus angka bulat >= 0."; }
    if ($p === false) { $errors[] = "Panjang harus angka bulat >= 1."; }

    // 2. bila tidak ada error, olah teks
    if (empty($errors)) {
        $hasil = [
            "Jumlah byte (strlen)"        => strlen($teks),
            "Jumlah karakter (mb_strlen)" => mb_strlen($teks),
            "Huruf besar (strtoupper)"    => mb_strtoupper($teks),
            "Huruf kecil (strtolower)"    => mb_strtolower($teks),
            "Potongan (substr)"           => mb_substr($teks, $m, $p),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Analisis Teks</title></head>
<body>
<h2>Analisis Teks</h2>
<form method="post" action="">
  Teks: <input type="text" name="teks" size="40" value="<?= htmlspecialchars($teks) ?>"><br><br>
  Posisi awal: <input type="text" name="mulai" value="<?= htmlspecialchars($mulai) ?>">
  Panjang: <input type="text" name="panjang" value="<?= htmlspecialchars($panjang) ?>"><br><br>
  <button type="submit">Analisis</button>
</form>

<?php if (!empty($errors)): ?>
  <ul style="color:red">
    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php if (!empty($hasil)): ?>
  <h3>Hasil</h3>
  <?php foreach ($hasil as $label => $nilai): ?>
    <?= htmlspecialchars($label) ?>: <b><?= htmlspecialchars((string) $nilai) ?></b><br>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>

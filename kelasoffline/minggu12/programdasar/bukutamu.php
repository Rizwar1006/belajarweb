<?php
$file   = __DIR__ . "/bukutamu.txt";
$errors = [];
$nama = $pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? "");
    $pesan = trim($_POST['pesan'] ?? "");

    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 30) {
        $errors[] = "Nama maksimal 30 karakter.";
    }
    if ($pesan === "") {
        $errors[] = "Pesan wajib diisi.";
    } elseif (mb_strlen($pesan) > 200) {
        $errors[] = "Pesan maksimal 200 karakter.";
    }

    if (empty($errors)) {
        // | dan baris baru dibuang agar format file tidak rusak
        $namaAman  = str_replace(["|", "\r", "\n"], " ", $nama);
        $pesanAman = str_replace(["|", "\r", "\n"], " ", $pesan);
        $baris = date("d/m/Y H:i")
               . "|" . $namaAman
               . "|" . $pesanAman . PHP_EOL;

        $f = fopen($file, "a");
        if ($f === false) {
            $errors[] = "Pesan gagal disimpan.";
        } else {
            flock($f, LOCK_EX);
            fwrite($f, $baris);
            flock($f, LOCK_UN);
            fclose($f);
            $nama = $pesan = "";
        }
    }
}

// Baca dan tampilkan
$entri = [];
if (file_exists($file)) {
    $f = fopen($file, "r");
    while (($baris = fgets($f)) !== false) {
        $bagian = explode("|", trim($baris), 3);
        if (count($bagian) === 3) {
            $entri[] = $bagian;
        }
    }
    fclose($f);
}
$entri = array_reverse($entri);   // terbaru di atas
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Buku Tamu</title></head>
<body>
<h2>Buku Tamu</h2>

<?php if (!empty($errors)): ?>
  <ul style="color:red">
    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" action="">
  Nama:<br><input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>
  Pesan:<br><textarea name="pesan" rows="3" cols="40"><?= htmlspecialchars($pesan) ?></textarea><br><br>
  <button type="submit">Kirim</button>
</form>

<hr>
<?php if (empty($entri)): ?>
  <p>Belum ada pesan.</p>
<?php else: ?>
  <?php foreach ($entri as $e): ?>
    <p>
      <b><?= htmlspecialchars($e[1]) ?></b> <small><?= htmlspecialchars($e[0]) ?></small><br>
      <?= htmlspecialchars($e[2]) ?>
    </p>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
